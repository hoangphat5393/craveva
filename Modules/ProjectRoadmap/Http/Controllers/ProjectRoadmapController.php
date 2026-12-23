<?php

namespace Modules\ProjectRoadmap\Http\Controllers;

use App\Http\Controllers\AccountBaseController;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectMilestone;
use App\Models\ProjectStatusSetting;
use App\Models\ProjectTimeLog;
use App\Models\ProjectTimeLogBreak;
use App\Models\Task;
use App\Models\TaskboardColumn;
use App\Models\Team;
use App\Models\User;
use App\Traits\ImportExcel;
use App\Traits\ProjectProgress;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Modules\ProjectRoadmap\DataTables\ProjectRoadmapDataTable;
use Modules\ProjectRoadmap\DataTables\ProjectTasksDataTable;

class ProjectRoadmapController extends AccountBaseController
{
    use ImportExcel, ProjectProgress;

    public function __construct()
    {
        parent::__construct();
        $this->pageTitle = 'projectroadmap::app.menu.projectRoadmap';
        $this->middleware(function ($request, $next) {
            abort_403(! in_array('projects', $this->user->modules));

            return $next($request);
        });
    }

    /**
     * Display a listing of the resource.
     *
     * @return Renderable
     */
    public function index(ProjectRoadmapDataTable $dataTable)
    {
        $viewPermission = user()->permission('view_projects');
        abort_403((! in_array($viewPermission, ['all', 'added', 'owned', 'both'])));

        if (config('ui.vue_modules.projectroadmap') && ! request()->ajax()) {
            return $this->renderVueIndex($viewPermission);
        }

        if (! request()->ajax()) {

            if (in_array('client', user_roles())) {
                $this->clients = User::client();
            } else {
                $this->clients = User::allClients();
                $this->allEmployees = User::allEmployees(null, true, ($viewPermission == 'all' ? 'all' : null));
            }

            $this->categories = ProjectCategory::all();
            $this->departments = Team::all();
            $this->projectStatus = ProjectStatusSetting::where('status', 'active')->get();
        }

        return $dataTable->render('projectroadmap::index', $this->data);

    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function show($id, ProjectTasksDataTable $dataTable)
    {

        $this->viewPermission = user()->permission('view_projects');
        $viewFilePermission = user()->permission('view_project_files');
        $this->viewMiroboardPermission = user()->permission('view_miroboard');
        $viewMilestonePermission = user()->permission('view_project_milestones');
        $this->viewPaymentPermission = user()->permission('view_project_payments');
        $this->viewProjectTimelogPermission = user()->permission('view_project_timelogs');
        $this->viewExpensePermission = user()->permission('view_project_expenses');
        $this->viewRatingPermission = user()->permission('view_project_rating');
        $this->viewBurndownChartPermission = user()->permission('view_project_burndown_chart');
        $this->viewProjectMemberPermission = user()->permission('view_project_members');

        $this->project = Project::with(['client', 'members', 'members.user', 'mentionProject', 'members.user.session', 'members.user.employeeDetail.designation',
            'milestones' => function ($q) use ($viewMilestonePermission) {
                if ($viewMilestonePermission == 'added') {
                    $q->where('added_by', user()->id);
                }
            },
            'milestones.currency', 'files' => function ($q) use ($viewFilePermission) {
                if ($viewFilePermission == 'added') {
                    $q->where('added_by', user()->id);
                }
            }])
            ->withTrashed()
            ->findOrFail($id)
            ->withCustomFields();

        $this->projectStatusColor = ProjectStatusSetting::where('status_name', $this->project->status)->first();
        $memberIds = $this->project->members->pluck('user_id')->toArray();
        $mentionIds = $this->project->mentionProject->pluck('user_id')->toArray();

        $query = Task::leftJoin('task_users', 'tasks.id', '=', 'task_users.task_id')
            ->select(
                'task_users.user_id',
                DB::raw('COUNT(DISTINCT task_users.id) AS assigned_tasks'),
                DB::raw("COUNT(DISTINCT CASE WHEN tasks.status = 'completed' THEN task_users.id END) AS completed_tasks"),
                DB::raw("COUNT(DISTINCT CASE WHEN tasks.status = 'incomplete' AND (tasks.due_date IS NULL OR tasks.due_date < NOW()) THEN task_users.id END) AS late_tasks")
            )
            ->whereIn('task_users.user_id', $memberIds)
            ->where('tasks.project_id', $this->project->id)
            ->groupBy('task_users.user_id');

        $taskCounts = $query->get()->pluck('assigned_tasks', 'user_id');
        $completedTaskCounts = $query->get()->pluck('completed_tasks', 'user_id');
        $lateTaskCounts = $query->get()->pluck('late_tasks', 'user_id');

        $totalHours = ProjectTimeLog::select('user_id', DB::raw('SUM(total_hours) as total_logged_hours'))
            ->whereIn('user_id', $memberIds)
            ->where('project_id', $this->project->id)
            ->groupBy('user_id')
            ->pluck('total_logged_hours', 'user_id');

        $this->data['taskCounts'] = $taskCounts;
        $this->data['completedTaskCounts'] = $completedTaskCounts;
        $this->data['lateTaskCounts'] = $lateTaskCounts;
        $this->data['totalHours'] = $totalHours;

        abort_403(! (
            $this->viewPermission == 'all'
            || $this->project->public
            || ($this->viewPermission == 'added' && user()->id == $this->project->added_by)
            || ($this->viewPermission == 'owned' && user()->id == $this->project->client_id && in_array('client', user_roles()))
            || ($this->viewPermission == 'owned' && in_array(user()->id, $memberIds) && in_array('employee', user_roles()))
            || ($this->viewPermission == 'both' && (user()->id == $this->project->client_id || user()->id == $this->project->added_by))
            || ($this->viewPermission == 'both' && (in_array(user()->id, $memberIds) || user()->id == $this->project->added_by) && in_array('employee', user_roles()))
            || (($this->viewPermission == 'none') && (! is_null(($this->project->mentionProject))) && in_array(user()->id, $mentionIds))
        ));

        $this->pageTitle = $this->project->project_name;

        $this->milestoneChart = $this->milestoneStatusChartData($id);
        $this->taskChart = $this->taskChartData($id);
        $this->taskPriorityChart = $this->taskPriorityChartData($id);
        $hoursLogged = $this->project->times()->sum('total_minutes');

        $breakMinutes = ProjectTimeLogBreak::projectBreakMinutes($id);

        $this->hoursBudgetChart = $this->hoursBudgetChartData($this->project, $hoursLogged, $breakMinutes);

        $this->taskBoardStatus = TaskboardColumn::all();

        $this->view = 'projectroadmap::ajax.tasks';

        if (config('ui.vue_modules.projectroadmap') && ! request()->ajax()) {
            return Inertia::render('Company/ProjectRoadmap/Show', [
                'project' => [
                    'id' => $this->project->id,
                    'project_name' => $this->project->project_name,
                    'project_short_code' => $this->project->project_short_code,
                    'status' => $this->project->status,
                    'completion_percent' => $this->project->completion_percent,
                    'client_name' => $this->project->client?->name,
                ],
                'milestoneChart' => $this->milestoneChart,
                'taskChart' => $this->taskChart,
                'members' => $this->project->members->map(function ($member) use ($taskCounts, $completedTaskCounts, $lateTaskCounts, $totalHours) {
                    $uid = $member->user_id;

                    return [
                        'id' => $uid,
                        'name' => $member->user?->name ?? '-',
                        'assigned_tasks' => (int) ($taskCounts[$uid] ?? 0),
                        'completed_tasks' => (int) ($completedTaskCounts[$uid] ?? 0),
                        'late_tasks' => (int) ($lateTaskCounts[$uid] ?? 0),
                        'total_hours' => round((float) ($totalHours[$uid] ?? 0), 2),
                    ];
                })->values(),
            ]);
        }

        return $dataTable->render('projectroadmap::show', $this->data);

    }

    /**
     * Render the Inertia Vue 3 index page for ProjectRoadmap when feature flag is enabled.
     */
    private function renderVueIndex(string $viewPermission): Response
    {
        $user = user();
        $roles = user_roles();
        $search = trim((string) request('search', ''));
        $status = trim((string) request('status', ''));

        $projects = Project::with('client')
            ->when($viewPermission === 'added', fn ($q) => $q->where('added_by', $user->id))
            ->when($viewPermission === 'owned' && in_array('client', $roles), fn ($q) => $q->where('client_id', $user->id))
            ->when($viewPermission === 'owned' && in_array('employee', $roles), function ($q) use ($user) {
                $q->whereHas('members', fn ($m) => $m->where('user_id', $user->id));
            })
            ->when($viewPermission === 'both', function ($q) use ($user, $roles) {
                $q->where(function ($sub) use ($user, $roles) {
                    $sub->where('added_by', $user->id);
                    if (in_array('client', $roles)) {
                        $sub->orWhere('client_id', $user->id);
                    }
                    if (in_array('employee', $roles)) {
                        $sub->orWhereHas('members', fn ($m) => $m->where('user_id', $user->id));
                    }
                });
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('project_name', 'like', "%{$search}%")
                        ->orWhere('project_short_code', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Project $project) => [
                'id' => $project->id,
                'project_short_code' => $project->project_short_code,
                'project_name' => $project->project_name,
                'client_name' => $project->client?->name,
                'deadline' => $project->deadline ? $project->deadline->format('Y-m-d') : null,
                'completion_percent' => $project->completion_percent,
                'status' => $project->status,
            ]);

        return Inertia::render('Company/ProjectRoadmap/Index', [
            'projects' => $projects,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
            'statuses' => ProjectStatusSetting::where('status', 'active')->get(['status_name']),
        ]);
    }

    /**
     * XXXXXXXXXXX
     *
     * @return array
     */
    public function taskChartData($id)
    {
        $taskStatus = TaskboardColumn::all();
        $data['labels'] = $taskStatus->pluck('column_name');
        $data['colors'] = $taskStatus->pluck('label_color');
        $data['values'] = [];

        foreach ($taskStatus as $label) {
            $data['values'][] = Task::where('project_id', $id)->where('tasks.board_column_id', $label->id)->count();
        }

        return $data;
    }

    /**
     * XXXXXXXXXXX
     *
     * @return array
     */
    public function hoursBudgetChartData($project, $hoursLogged, $breakMinutes)
    {
        $hoursBudget = $project->hours_allocated ?: 0;

        $hoursLogged = intdiv($hoursLogged - $breakMinutes, 60);
        $overRun = $hoursLogged - $hoursBudget;
        $overRun = $overRun < 0 ? 0 : $overRun;
        $hoursLogged = ($hoursLogged > $hoursBudget) ? $hoursBudget : $hoursLogged;

        $data['labels'] = [__('app.planned'), __('app.actual')];
        $data['colors'] = ['#2cb100', '#d30000'];
        $data['threshold'] = $hoursBudget;
        $dataset = [
            [
                'name' => __('app.planned'),
                'values' => [$hoursBudget, $hoursLogged],
            ],
            [
                'name' => __('app.overrun'),
                'values' => [0, $overRun],
            ],
        ];
        $data['datasets'] = $dataset;

        return $data;
    }

    /**
     * XXXXXXXXXXX
     *
     * @return array
     */
    public function milestoneStatusChartData($id)
    {
        $completeStatus = ProjectMilestone::where('project_id', $id)->where('status', 'complete')->count();
        $incompleteStatus = ProjectMilestone::where('project_id', $id)->where('status', 'incomplete')->count();
        $data['labels'] = [__('app.complete'), __('app.incomplete')];
        $data['colors'] = ['#2cb100', '#d30000'];
        $data['values'] = [$completeStatus, $incompleteStatus];

        return $data;
    }

    public function taskPriorityChartData($id)
    {
        $taskPriority = Task::where('project_id', $id)->get()
            ->groupBy('priority')
            ->map
            ->count();

        $data = [
            'labels' => [],
            'values' => [],
            'colors' => ['rgba(153, 102, 255, 0.2)'],
            'name' => __('app.tasks'),
        ];

        foreach ($taskPriority as $key => $value) {
            $data['labels'][] = __('app.'.$key);
            $data['values'][] = $value;
        }

        return $data;
    }
}
