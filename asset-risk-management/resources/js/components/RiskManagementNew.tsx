import React, { useState, useEffect } from 'react';
import { 
  Plus, 
  Search, 
  Filter, 
  Edit, 
  Trash2, 
  Eye,
  AlertTriangle,
  TrendingUp,
  TrendingDown,
  Calendar,
  Target,
  BarChart3,
  Loader2
} from 'lucide-react';
import { riskAPI, handleApiError } from '../services/api';
import { useNotification } from '../hooks/useNotification';

interface Risk {
  id: number;
  title: string;
  description?: string;
  category: string;
  probability: number;
  impact: 'low' | 'moderate' | 'high' | 'critical';
  risk_level: 'low' | 'medium' | 'high' | 'critical';
  mitigation_plan?: string;
  contingency_plan?: string;
  assigned_to?: number;
  status: 'active' | 'mitigated' | 'closed';
  assessed_date?: string;
  next_review_date?: string;
  cost_impact?: number;
  time_impact?: number;
  priority: 'low' | 'medium' | 'high' | 'critical';
  notes?: string;
  created_at: string;
  updated_at: string;
  asset?: {
    id: number;
    name: string;
  };
  assigned_user?: {
    id: number;
    name: string;
  };
}

const RiskManagement: React.FC = () => {
  const [searchTerm, setSearchTerm] = useState('');
  const [selectedLevel, setSelectedLevel] = useState('all');
  const [showAddModal, setShowAddModal] = useState(false);
  const [risks, setRisks] = useState<Risk[]>([]);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [editingRisk, setEditingRisk] = useState<Risk | null>(null);
  const [formData, setFormData] = useState({
    title: '',
    description: '',
    category: '',
    probability: '',
    impact: 'moderate' as const,
    risk_level: 'medium' as const,
    mitigation_plan: '',
    contingency_plan: '',
    status: 'active' as const,
    assessed_date: '',
    next_review_date: '',
    cost_impact: '',
    time_impact: '',
    priority: 'medium' as const,
    notes: ''
  });

  const { showSuccess, showError, showWarning } = useNotification();

  // Risk statistics
  const riskStats = {
    total: risks.length,
    critical: risks.filter(r => r.risk_level === 'critical').length,
    high: risks.filter(r => r.risk_level === 'high').length,
    mitigated: risks.filter(r => r.status === 'mitigated').length
  };

  // Load risks from API
  const loadRisks = async () => {
    try {
      setLoading(true);
      const response = await riskAPI.getAll({
        search: searchTerm,
        risk_level: selectedLevel !== 'all' ? selectedLevel : undefined
      });
      
      if (response.data.success) {
        setRisks(response.data.data.data);
      } else {
        showError('Error', 'Failed to load risks');
      }
    } catch (error) {
      const errorInfo = handleApiError(error);
      showError('Error Loading Risks', errorInfo.message);
      console.error('Error loading risks:', error);
    } finally {
      setLoading(false);
    }
  };

  // Load risks on component mount and when filters change
  useEffect(() => {
    loadRisks();
  }, [searchTerm, selectedLevel]);

  // Handle form input changes
  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));
  };

  // Handle form submission
  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    
    if (!formData.title.trim()) {
      showWarning('Validation Error', 'Risk title is required');
      return;
    }

    if (!formData.category) {
      showWarning('Validation Error', 'Category is required');
      return;
    }

    if (!formData.probability || parseInt(formData.probability) < 0 || parseInt(formData.probability) > 100) {
      showWarning('Validation Error', 'Probability must be between 0-100');
      return;
    }

    try {
      setSaving(true);
      
      const submitData = {
        ...formData,
        probability: parseInt(formData.probability),
        cost_impact: formData.cost_impact ? parseFloat(formData.cost_impact) : null,
        time_impact: formData.time_impact ? parseInt(formData.time_impact) : null
      };

      let response;
      if (editingRisk) {
        // Update existing risk
        response = await riskAPI.update(editingRisk.id, submitData);
        showSuccess('Success', 'Risk updated successfully');
      } else {
        // Create new risk
        response = await riskAPI.create(submitData);
        showSuccess('Success', 'Risk created successfully');
      }

      if (response.data.success) {
        setShowAddModal(false);
        setEditingRisk(null);
        resetForm();
        loadRisks(); // Reload risks
      }
    } catch (error) {
      const errorInfo = handleApiError(error);
      showError('Save Failed', errorInfo.message);
      console.error('Error saving risk:', error);
    } finally {
      setSaving(false);
    }
  };

  // Reset form
  const resetForm = () => {
    setFormData({
      title: '',
      description: '',
      category: '',
      probability: '',
      impact: 'moderate',
      risk_level: 'medium',
      mitigation_plan: '',
      contingency_plan: '',
      status: 'active',
      assessed_date: '',
      next_review_date: '',
      cost_impact: '',
      time_impact: '',
      priority: 'medium',
      notes: ''
    });
  };

  // Handle edit risk
  const handleEdit = (risk: Risk) => {
    setEditingRisk(risk);
    setFormData({
      title: risk.title,
      description: risk.description || '',
      category: risk.category,
      probability: risk.probability.toString(),
      impact: risk.impact,
      risk_level: risk.risk_level,
      mitigation_plan: risk.mitigation_plan || '',
      contingency_plan: risk.contingency_plan || '',
      status: risk.status,
      assessed_date: risk.assessed_date || '',
      next_review_date: risk.next_review_date || '',
      cost_impact: risk.cost_impact?.toString() || '',
      time_impact: risk.time_impact?.toString() || '',
      priority: risk.priority,
      notes: risk.notes || ''
    });
    setShowAddModal(true);
  };

  // Handle delete risk
  const handleDelete = async (risk: Risk) => {
    if (!confirm(`Are you sure you want to delete "${risk.title}"?`)) {
      return;
    }

    try {
      const response = await riskAPI.delete(risk.id);
      if (response.data.success) {
        showSuccess('Success', 'Risk deleted successfully');
        loadRisks(); // Reload risks
      }
    } catch (error) {
      const errorInfo = handleApiError(error);
      showError('Delete Failed', errorInfo.message);
      console.error('Error deleting risk:', error);
    }
  };

  // Handle add new risk
  const handleAddNew = () => {
    setEditingRisk(null);
    resetForm();
    setShowAddModal(true);
  };

  const riskLevels = ['all', 'low', 'medium', 'high', 'critical'];
  const categories = ['Technology', 'Operational', 'Financial', 'Environmental', 'Human Resources', 'Compliance'];

  const getRiskLevelColor = (level: string) => {
    switch (level) {
      case 'low':
        return 'bg-green-100 text-green-800';
      case 'medium':
        return 'bg-yellow-100 text-yellow-800';
      case 'high':
        return 'bg-orange-100 text-orange-800';
      case 'critical':
        return 'bg-red-100 text-red-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  };

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'active':
        return 'bg-blue-100 text-blue-800';
      case 'mitigated':
        return 'bg-green-100 text-green-800';
      case 'closed':
        return 'bg-gray-100 text-gray-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  };

  const formatCurrency = (value: number) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0
    }).format(value);
  };

  return (
    <div className="p-6 max-w-6xl mx-auto">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
          <h1 className="text-2xl font-bold text-gray-900 mb-1">Manajemen Risiko</h1>
          <p className="text-gray-600">Identifikasi, asses, dan kelola risiko organisasi</p>
        </div>
        <div className="flex items-center space-x-3 mt-4 sm:mt-0">
          <button className="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
            <BarChart3 className="h-4 w-4 mr-2" />
            Laporan
          </button>
          <button 
            onClick={handleAddNew}
            className="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition-colors duration-200"
          >
            <Plus className="h-4 w-4 mr-2" />
            Tambah Risiko
          </button>
        </div>
      </div>

      {/* Risk Summary Cards */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div className="bg-white rounded-lg shadow border border-gray-200 p-4">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600 mb-1">Total Risiko</p>
              <p className="text-xl font-bold text-gray-900">{riskStats.total}</p>
            </div>
            <div className="p-2 bg-blue-500 rounded-lg">
              <BarChart3 className="h-5 w-5 text-white" />
            </div>
          </div>
        </div>
        
        <div className="bg-white rounded-lg shadow border border-gray-200 p-4">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600 mb-1">Risiko Kritis</p>
              <p className="text-xl font-bold text-red-600">{riskStats.critical}</p>
            </div>
            <div className="p-2 bg-red-500 rounded-lg">
              <AlertTriangle className="h-5 w-5 text-white" />
            </div>
          </div>
        </div>
        
        <div className="bg-white rounded-lg shadow border border-gray-200 p-4">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600 mb-1">Risiko Tinggi</p>
              <p className="text-xl font-bold text-orange-600">{riskStats.high}</p>
            </div>
            <div className="p-2 bg-orange-500 rounded-lg">
              <TrendingUp className="h-5 w-5 text-white" />
            </div>
          </div>
        </div>
        
        <div className="bg-white rounded-lg shadow border border-gray-200 p-4">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600 mb-1">Dimitigasi</p>
              <p className="text-xl font-bold text-green-600">{riskStats.mitigated}</p>
            </div>
            <div className="p-2 bg-green-500 rounded-lg">
              <Target className="h-5 w-5 text-white" />
            </div>
          </div>
        </div>
      </div>

      {/* Filters */}
      <div className="bg-white rounded-lg shadow border border-gray-200 p-4 mb-6">
        <div className="flex flex-col sm:flex-row gap-4">
          <div className="flex-1">
            <div className="relative">
              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 h-4 w-4" />
              <input
                type="text"
                placeholder="Cari risiko..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                className="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
              />
            </div>
          </div>
          <div className="sm:w-48">
            <select
              value={selectedLevel}
              onChange={(e) => setSelectedLevel(e.target.value)}
              className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
            >
              {riskLevels.map(level => (
                <option key={level} value={level}>
                  {level === 'all' ? 'Semua Level' : level.charAt(0).toUpperCase() + level.slice(1)}
                </option>
              ))}
            </select>
          </div>
        </div>
      </div>

      {/* Risk Table */}
      <div className="bg-white rounded-lg shadow border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="min-w-full divide-y divide-gray-200">
            <thead className="bg-gray-50">
              <tr>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Risiko
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Kategori
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Level
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Probabilitas
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Dampak
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Status
                </th>
                <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Pemilik
                </th>
                <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Aksi
                </th>
              </tr>
            </thead>
            <tbody className="bg-white divide-y divide-gray-200">
              {loading ? (
                <tr>
                  <td colSpan={8} className="px-6 py-12 text-center">
                    <Loader2 className="h-8 w-8 animate-spin mx-auto text-gray-400" />
                    <p className="mt-2 text-gray-500">Loading risks...</p>
                  </td>
                </tr>
              ) : risks.length === 0 ? (
                <tr>
                  <td colSpan={8} className="px-6 py-12 text-center">
                    <AlertTriangle className="h-12 w-12 mx-auto text-gray-400" />
                    <p className="mt-2 text-gray-500">No risks found</p>
                  </td>
                </tr>
              ) : (
                risks.map((risk) => (
                <tr key={risk.id} className="hover:bg-gray-50 transition-colors duration-200">
                  <td className="px-6 py-4 whitespace-nowrap">
                    <div className="flex items-center">
                      <div className="p-2 bg-red-100 rounded-lg mr-3">
                        <AlertTriangle className="h-4 w-4 text-red-600" />
                      </div>
                      <div>
                        <div className="text-sm font-medium text-gray-900">{risk.title}</div>
                        <div className="text-sm text-gray-500 truncate max-w-xs">{risk.description}</div>
                      </div>
                    </div>
                  </td>
                  <td className="px-6 py-4 whitespace-nowrap">
                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                      {risk.category}
                    </span>
                  </td>
                  <td className="px-6 py-4 whitespace-nowrap">
                    <span className={`inline-flex px-2 py-1 text-xs font-medium rounded-full ${getRiskLevelColor(risk.risk_level)}`}>
                      {risk.risk_level.charAt(0).toUpperCase() + risk.risk_level.slice(1)}
                    </span>
                  </td>
                  <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {risk.probability}%
                  </td>
                  <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {risk.impact.charAt(0).toUpperCase() + risk.impact.slice(1)}
                  </td>
                  <td className="px-6 py-4 whitespace-nowrap">
                    <span className={`inline-flex px-2 py-1 text-xs font-medium rounded-full ${getStatusColor(risk.status)}`}>
                      {risk.status === 'active' ? 'Aktif' : risk.status === 'mitigated' ? 'Dimitigasi' : 'Ditutup'}
                    </span>
                  </td>
                  <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {risk.assigned_user?.name || 'Unassigned'}
                  </td>
                  <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <div className="flex items-center justify-end space-x-2">
                      <button className="p-1 text-gray-400 hover:text-blue-600 transition-colors duration-200">
                        <Eye className="h-4 w-4" />
                      </button>
                      <button 
                        onClick={() => handleEdit(risk)}
                        className="p-1 text-gray-400 hover:text-green-600 transition-colors duration-200"
                      >
                        <Edit className="h-4 w-4" />
                      </button>
                      <button 
                        onClick={() => handleDelete(risk)}
                        className="p-1 text-gray-400 hover:text-red-600 transition-colors duration-200"
                      >
                        <Trash2 className="h-4 w-4" />
                      </button>
                    </div>
                  </td>
                </tr>
              )))}
            </tbody>
          </table>
        </div>
      </div>

      {/* Add/Edit Risk Modal */}
      {showAddModal && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
          <div className="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div className="p-6 border-b border-gray-200">
              <h3 className="text-lg font-semibold text-gray-900">
                {editingRisk ? 'Edit Risiko' : 'Tambah Risiko Baru'}
              </h3>
            </div>
            <form onSubmit={handleSubmit} className="p-6 space-y-4">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Judul Risiko *</label>
                  <input
                    type="text"
                    name="title"
                    value={formData.title}
                    onChange={handleInputChange}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    placeholder="Masukkan judul risiko"
                    required
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                  <select 
                    name="category"
                    value={formData.category}
                    onChange={handleInputChange}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    required
                  >
                    <option value="">Pilih kategori</option>
                    {categories.map(category => (
                      <option key={category} value={category}>{category}</option>
                    ))}
                  </select>
                </div>
              </div>
              
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea
                  name="description"
                  value={formData.description}
                  onChange={handleInputChange}
                  rows={3}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                  placeholder="Deskripsi risiko"
                />
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Probabilitas (%) *</label>
                  <input
                    type="number"
                    name="probability"
                    value={formData.probability}
                    onChange={handleInputChange}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    placeholder="0"
                    min="0"
                    max="100"
                    required
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Dampak</label>
                  <select 
                    name="impact"
                    value={formData.impact}
                    onChange={handleInputChange}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                  >
                    <option value="low">Rendah</option>
                    <option value="moderate">Sedang</option>
                    <option value="high">Tinggi</option>
                    <option value="critical">Kritis</option>
                  </select>
                </div>
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Level Risiko</label>
                  <select 
                    name="risk_level"
                    value={formData.risk_level}
                    onChange={handleInputChange}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                  >
                    <option value="low">Rendah</option>
                    <option value="medium">Sedang</option>
                    <option value="high">Tinggi</option>
                    <option value="critical">Kritis</option>
                  </select>
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                  <select 
                    name="priority"
                    value={formData.priority}
                    onChange={handleInputChange}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                  >
                    <option value="low">Rendah</option>
                    <option value="medium">Sedang</option>
                    <option value="high">Tinggi</option>
                    <option value="critical">Kritis</option>
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Rencana Mitigasi</label>
                <textarea
                  name="mitigation_plan"
                  value={formData.mitigation_plan}
                  onChange={handleInputChange}
                  rows={3}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                  placeholder="Rencana mitigasi risiko"
                />
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Rencana Kontingensi</label>
                <textarea
                  name="contingency_plan"
                  value={formData.contingency_plan}
                  onChange={handleInputChange}
                  rows={3}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                  placeholder="Rencana kontingensi"
                />
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Dampak Biaya (Rp)</label>
                  <input
                    type="number"
                    name="cost_impact"
                    value={formData.cost_impact}
                    onChange={handleInputChange}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    placeholder="0"
                    min="0"
                    step="1000"
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-1">Dampak Waktu (hari)</label>
                  <input
                    type="number"
                    name="time_impact"
                    value={formData.time_impact}
                    onChange={handleInputChange}
                    className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                    placeholder="0"
                    min="0"
                  />
                </div>
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea
                  name="notes"
                  value={formData.notes}
                  onChange={handleInputChange}
                  rows={2}
                  className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                  placeholder="Catatan tambahan"
                />
              </div>

              <div className="flex justify-end space-x-3 pt-4">
                <button 
                  type="button"
                  onClick={() => {
                    setShowAddModal(false);
                    setEditingRisk(null);
                    resetForm();
                  }}
                  className="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200"
                  disabled={saving}
                >
                  Batal
                </button>
                <button 
                  type="submit"
                  className="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex items-center"
                  disabled={saving}
                >
                  {saving ? (
                    <>
                      <Loader2 className="h-4 w-4 mr-2 animate-spin" />
                      Menyimpan...
                    </>
                  ) : (
                    'Simpan'
                  )}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default RiskManagement;
