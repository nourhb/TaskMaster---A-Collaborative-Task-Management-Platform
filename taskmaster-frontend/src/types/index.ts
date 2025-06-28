export interface User {
  id: number;
  name: string;
  email: string;
  avatar?: string;
  bio?: string;
  position?: string;
  department?: string;
  email_verified_at?: string;
  created_at: string;
  updated_at: string;
  roles?: Role[];
}

export interface Role {
  id: number;
  name: string;
  guard_name: string;
}

export interface Project {
  id: number;
  name: string;
  description?: string;
  status: 'active' | 'completed' | 'archived';
  start_date?: string;
  end_date?: string;
  owner_id: number;
  color?: string;
  icon?: string;
  created_at: string;
  updated_at: string;
  owner: User;
  users: User[];
  tasks: Task[];
  progress: number;
  overdue_tasks_count: number;
  upcoming_tasks_count: number;
}

export interface Task {
  id: number;
  title: string;
  description?: string;
  status: 'todo' | 'in_progress' | 'review' | 'completed';
  priority: 'low' | 'medium' | 'high';
  due_date?: string;
  project_id: number;
  assigned_to?: number;
  created_by: number;
  estimated_hours?: number;
  actual_hours?: number;
  tags?: string[];
  created_at: string;
  updated_at: string;
  project: Project;
  assignee?: User;
  creator: User;
  comments: Comment[];
  attachments: Attachment[];
  subtasks: Subtask[];
  priority_color: string;
  status_color: string;
}

export interface Comment {
  id: number;
  content: string;
  user_id: number;
  task_id?: number;
  project_id?: number;
  parent_id?: number;
  is_edited: boolean;
  created_at: string;
  updated_at: string;
  user: User;
  parent?: Comment;
  children: Comment[];
  reactions: Reaction[];
}

export interface Attachment {
  id: number;
  filename: string;
  original_name: string;
  mime_type: string;
  size: number;
  path: string;
  task_id: number;
  created_at: string;
  updated_at: string;
}

export interface Subtask {
  id: number;
  title: string;
  completed: boolean;
  task_id: number;
  created_at: string;
  updated_at: string;
}

export interface Reaction {
  id: number;
  type: string;
  user_id: number;
  comment_id: number;
  created_at: string;
  updated_at: string;
}

export interface ProjectUser {
  id: number;
  project_id: number;
  user_id: number;
  role: 'owner' | 'team_lead' | 'member';
  created_at: string;
  updated_at: string;
  user: User;
}

export interface DashboardStats {
  total_projects: number;
  active_projects: number;
  total_tasks: number;
  completed_tasks: number;
  overdue_tasks: number;
  due_soon_tasks: number;
  assigned_to_me: number;
  recent_activities: Activity[];
}

export interface Activity {
  id: number;
  type: string;
  description: string;
  user_id: number;
  project_id?: number;
  task_id?: number;
  created_at: string;
  user: User;
  project?: Project;
  task?: Task;
}

export interface KanbanData {
  todo: Task[];
  in_progress: Task[];
  review: Task[];
  completed: Task[];
}

export interface ApiResponse<T> {
  data?: T;
  message: string;
  errors?: Record<string, string[]>;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number;
  to: number;
}

export interface LoginCredentials {
  email: string;
  password: string;
}

export interface RegisterData {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
  position?: string;
  department?: string;
}

export interface CreateProjectData {
  name: string;
  description?: string;
  status?: 'active' | 'completed' | 'archived';
  start_date?: string;
  end_date?: string;
  color?: string;
  icon?: string;
  team_members?: Array<{
    user_id: number;
    role: 'owner' | 'team_lead' | 'member';
  }>;
}

export interface CreateTaskData {
  title: string;
  description?: string;
  status?: 'todo' | 'in_progress' | 'review' | 'completed';
  priority?: 'low' | 'medium' | 'high';
  due_date?: string;
  project_id: number;
  assigned_to?: number;
  estimated_hours?: number;
  tags?: string[];
}

export interface CreateCommentData {
  content: string;
  task_id?: number;
  project_id?: number;
  parent_id?: number;
} 