import axios, { AxiosInstance, AxiosResponse } from 'axios';
import { 
  User, 
  Project, 
  Task, 
  Comment, 
  LoginCredentials, 
  RegisterData,
  CreateProjectData,
  CreateTaskData,
  CreateCommentData,
  ApiResponse,
  PaginatedResponse,
  DashboardStats,
  KanbanData
} from '../types';

class ApiService {
  private api: AxiosInstance;

  constructor() {
    this.api = axios.create({
      baseURL: process.env.REACT_APP_API_URL || 'http://localhost:8000/api',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
    });

    // Add request interceptor to include auth token
    this.api.interceptors.request.use((config) => {
      const token = localStorage.getItem('token');
      if (token) {
        config.headers.Authorization = `Bearer ${token}`;
      }
      return config;
    });

    // Add response interceptor to handle errors
    this.api.interceptors.response.use(
      (response) => response,
      (error) => {
        if (error.response?.status === 401) {
          localStorage.removeItem('token');
          localStorage.removeItem('user');
          window.location.href = '/login';
        }
        return Promise.reject(error);
      }
    );
  }

  // Auth endpoints
  async login(credentials: LoginCredentials): Promise<ApiResponse<{ user: User; token: string }>> {
    const response = await this.api.post('/auth/login', credentials);
    return response.data;
  }

  async register(data: RegisterData): Promise<ApiResponse<{ user: User; token: string }>> {
    const response = await this.api.post('/auth/register', data);
    return response.data;
  }

  async logout(): Promise<ApiResponse<null>> {
    const response = await this.api.post('/auth/logout');
    return response.data;
  }

  async getProfile(): Promise<ApiResponse<User>> {
    const response = await this.api.get('/auth/me');
    return response.data;
  }

  async updateProfile(data: Partial<User>): Promise<ApiResponse<User>> {
    const response = await this.api.put('/auth/profile', data);
    return response.data;
  }

  // Dashboard endpoints
  async getDashboard(): Promise<ApiResponse<DashboardStats>> {
    const response = await this.api.get('/dashboard');
    return response.data;
  }

  async getDashboardStats(): Promise<ApiResponse<DashboardStats>> {
    const response = await this.api.get('/dashboard/statistics');
    return response.data;
  }

  // Project endpoints
  async getProjects(params?: Record<string, any>): Promise<PaginatedResponse<Project>> {
    const response = await this.api.get('/projects', { params });
    return response.data;
  }

  async getProject(id: number): Promise<ApiResponse<Project>> {
    const response = await this.api.get(`/projects/${id}`);
    return response.data;
  }

  async createProject(data: CreateProjectData): Promise<ApiResponse<Project>> {
    const response = await this.api.post('/projects', data);
    return response.data;
  }

  async updateProject(id: number, data: Partial<CreateProjectData>): Promise<ApiResponse<Project>> {
    const response = await this.api.put(`/projects/${id}`, data);
    return response.data;
  }

  async deleteProject(id: number): Promise<ApiResponse<null>> {
    const response = await this.api.delete(`/projects/${id}`);
    return response.data;
  }

  async addTeamMember(projectId: number, userId: number, role: string): Promise<ApiResponse<null>> {
    const response = await this.api.post(`/projects/${projectId}/team-members`, {
      user_id: userId,
      role,
    });
    return response.data;
  }

  async removeTeamMember(projectId: number, userId: number): Promise<ApiResponse<null>> {
    const response = await this.api.delete(`/projects/${projectId}/team-members`, {
      data: { user_id: userId },
    });
    return response.data;
  }

  async getProjectStats(projectId: number): Promise<ApiResponse<any>> {
    const response = await this.api.get(`/projects/${projectId}/statistics`);
    return response.data;
  }

  // Task endpoints
  async getTasks(params?: Record<string, any>): Promise<PaginatedResponse<Task>> {
    const response = await this.api.get('/tasks', { params });
    return response.data;
  }

  async getTask(id: number): Promise<ApiResponse<Task>> {
    const response = await this.api.get(`/tasks/${id}`);
    return response.data;
  }

  async createTask(data: CreateTaskData): Promise<ApiResponse<Task>> {
    const response = await this.api.post('/tasks', data);
    return response.data;
  }

  async updateTask(id: number, data: Partial<CreateTaskData>): Promise<ApiResponse<Task>> {
    const response = await this.api.put(`/tasks/${id}`, data);
    return response.data;
  }

  async deleteTask(id: number): Promise<ApiResponse<null>> {
    const response = await this.api.delete(`/tasks/${id}`);
    return response.data;
  }

  async updateTaskStatus(id: number, status: string): Promise<ApiResponse<Task>> {
    const response = await this.api.put(`/tasks/${id}/status`, { status });
    return response.data;
  }

  async assignTask(id: number, userId: number): Promise<ApiResponse<Task>> {
    const response = await this.api.put(`/tasks/${id}/assign`, { assigned_to: userId });
    return response.data;
  }

  async getKanbanData(params?: Record<string, any>): Promise<ApiResponse<KanbanData>> {
    const response = await this.api.get('/tasks/kanban', { params });
    return response.data;
  }

  async getTaskStats(params?: Record<string, any>): Promise<ApiResponse<any>> {
    const response = await this.api.get('/tasks/statistics', { params });
    return response.data;
  }

  async bulkUpdateTaskStatus(taskIds: number[], status: string): Promise<ApiResponse<null>> {
    const response = await this.api.put('/tasks/bulk/status', { task_ids: taskIds, status });
    return response.data;
  }

  // Comment endpoints
  async getComments(params?: Record<string, any>): Promise<PaginatedResponse<Comment>> {
    const response = await this.api.get('/comments', { params });
    return response.data;
  }

  async createComment(data: CreateCommentData): Promise<ApiResponse<Comment>> {
    const response = await this.api.post('/comments', data);
    return response.data;
  }

  async updateComment(id: number, content: string): Promise<ApiResponse<Comment>> {
    const response = await this.api.put(`/comments/${id}`, { content });
    return response.data;
  }

  async deleteComment(id: number): Promise<ApiResponse<null>> {
    const response = await this.api.delete(`/comments/${id}`);
    return response.data;
  }

  async getTaskComments(taskId: number): Promise<ApiResponse<Comment[]>> {
    const response = await this.api.get(`/tasks/${taskId}/comments`);
    return response.data;
  }

  async getProjectComments(projectId: number): Promise<ApiResponse<Comment[]>> {
    const response = await this.api.get(`/projects/${projectId}/comments`);
    return response.data;
  }

  // User endpoints
  async getUsers(params?: Record<string, any>): Promise<PaginatedResponse<User>> {
    const response = await this.api.get('/users', { params });
    return response.data;
  }

  async getUser(id: number): Promise<ApiResponse<User>> {
    const response = await this.api.get(`/users/${id}`);
    return response.data;
  }

  async searchUsers(query: string): Promise<ApiResponse<User[]>> {
    const response = await this.api.get('/users/search', { params: { q: query } });
    return response.data;
  }

  // File upload
  async uploadFile(file: File): Promise<ApiResponse<{ url: string; filename: string }>> {
    const formData = new FormData();
    formData.append('file', file);
    
    const response = await this.api.post('/upload', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  }
}

export default new ApiService(); 