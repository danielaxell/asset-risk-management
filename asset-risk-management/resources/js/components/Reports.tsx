import React, { useState } from 'react';
import { 
  Download, 
  Calendar, 
  BarChart3, 
  PieChart, 
  TrendingUp,
  TrendingDown,
  FileText,
  Filter,
  Eye
} from 'lucide-react';

const Reports: React.FC = () => {
  const [selectedReport, setSelectedReport] = useState('asset-summary');
  const [dateRange, setDateRange] = useState('30-days');

  const reportTypes = [
    {
      id: 'asset-summary',
      title: 'Ringkasan Aset',
      description: 'Laporan komprehensif tentang semua aset organisasi',
      icon: BarChart3,
      color: 'bg-blue-500'
    },
    {
      id: 'risk-analysis',
      title: 'Analisis Risiko',
      description: 'Evaluasi dan analisis risiko yang teridentifikasi',
      icon: PieChart,
      color: 'bg-red-500'
    },
    {
      id: 'maintenance-report',
      title: 'Laporan Maintenance',
      description: 'Status dan jadwal maintenance aset',
      icon: Calendar,
      color: 'bg-green-500'
    },
    {
      id: 'compliance-report',
      title: 'Laporan Compliance',
      description: 'Tingkat kepatuhan terhadap standar dan regulasi',
      icon: FileText,
      color: 'bg-purple-500'
    }
  ];

  const sampleData = {
    'asset-summary': {
      totalAssets: 1247,
      totalValue: 'Rp 2.4M',
      activeAssets: 1156,
      maintenanceAssets: 67,
      inactiveAssets: 24,
      categories: [
        { name: 'IT Infrastructure', count: 156, value: 'Rp 450M' },
        { name: 'Transportation', count: 89, value: 'Rp 320M' },
        { name: 'Manufacturing', count: 234, value: 'Rp 680M' },
        { name: 'HVAC', count: 67, value: 'Rp 180M' },
        { name: 'Power Systems', count: 45, value: 'Rp 220M' }
      ]
    },
    'risk-analysis': {
      totalRisks: 23,
      criticalRisks: 3,
      highRisks: 7,
      mediumRisks: 10,
      lowRisks: 3,
      mitigatedRisks: 8,
      riskCategories: [
        { name: 'Technology', count: 8, percentage: 35 },
        { name: 'Operational', count: 6, percentage: 26 },
        { name: 'Financial', count: 4, percentage: 17 },
        { name: 'Environmental', count: 3, percentage: 13 },
        { name: 'Human Resources', count: 2, percentage: 9 }
      ]
    }
  };

  const getCurrentData = () => {
    return sampleData[selectedReport as keyof typeof sampleData] || {};
  };

  const currentData = getCurrentData();

  return (
    <div className="p-8 max-w-7xl mx-auto">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
          <h1 className="text-3xl font-bold text-gray-900 mb-2">Laporan & Analisis</h1>
          <p className="text-gray-600">Generate dan lihat laporan komprehensif tentang aset dan risiko</p>
        </div>
        <div className="mt-4 sm:mt-0 flex space-x-3">
          <select
            value={dateRange}
            onChange={(e) => setDateRange(e.target.value)}
            className="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200"
          >
            <option value="7-days">7 Hari Terakhir</option>
            <option value="30-days">30 Hari Terakhir</option>
            <option value="90-days">90 Hari Terakhir</option>
            <option value="1-year">1 Tahun Terakhir</option>
          </select>
          <button className="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors duration-200">
            <Download className="h-4 w-4 mr-2" />
            Download PDF
          </button>
        </div>
      </div>

      {/* Report Type Selection */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {reportTypes.map((report) => {
          const Icon = report.icon;
          const isSelected = selectedReport === report.id;
          
          return (
            <button
              key={report.id}
              onClick={() => setSelectedReport(report.id)}
              className={`p-6 rounded-xl border-2 transition-all duration-200 text-left ${
                isSelected 
                  ? 'border-blue-500 bg-blue-50 shadow-md' 
                  : 'border-gray-200 bg-white hover:border-gray-300 hover:shadow-sm'
              }`}
            >
              <div className="flex items-start justify-between mb-4">
                <div className={`${report.color} p-3 rounded-lg`}>
                  <Icon className="h-6 w-6 text-white" />
                </div>
                {isSelected && (
                  <div className="w-2 h-2 bg-blue-500 rounded-full"></div>
                )}
              </div>
              <h3 className="text-lg font-semibold text-gray-900 mb-2">{report.title}</h3>
              <p className="text-sm text-gray-600">{report.description}</p>
            </button>
          );
        })}
      </div>

      {/* Report Content */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div className="flex items-center justify-between mb-6">
          <h2 className="text-xl font-semibold text-gray-900">
            {reportTypes.find(r => r.id === selectedReport)?.title}
          </h2>
          <div className="flex space-x-2">
            <button className="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
              <Filter className="h-4 w-4 mr-2" />
              Filter
            </button>
            <button className="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
              <Eye className="h-4 w-4 mr-2" />
              Preview
            </button>
          </div>
        </div>

        {/* Asset Summary Report */}
        {selectedReport === 'asset-summary' && (
          <div className="space-y-6">
            {/* Summary Stats */}
            <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
              <div className="bg-blue-50 p-6 rounded-lg">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-medium text-blue-600">Total Aset</p>
                    <p className="text-2xl font-bold text-blue-900">{currentData.totalAssets}</p>
                  </div>
                  <BarChart3 className="h-8 w-8 text-blue-600" />
                </div>
              </div>
              <div className="bg-green-50 p-6 rounded-lg">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-medium text-green-600">Nilai Total</p>
                    <p className="text-2xl font-bold text-green-900">{currentData.totalValue}</p>
                  </div>
                  <TrendingUp className="h-8 w-8 text-green-600" />
                </div>
              </div>
              <div className="bg-yellow-50 p-6 rounded-lg">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-medium text-yellow-600">Aktif</p>
                    <p className="text-2xl font-bold text-yellow-900">{currentData.activeAssets}</p>
                  </div>
                  <TrendingUp className="h-8 w-8 text-yellow-600" />
                </div>
              </div>
              <div className="bg-red-50 p-6 rounded-lg">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-medium text-red-600">Maintenance</p>
                    <p className="text-2xl font-bold text-red-900">{currentData.maintenanceAssets}</p>
                  </div>
                  <TrendingDown className="h-8 w-8 text-red-600" />
                </div>
              </div>
            </div>

            {/* Categories Breakdown */}
            <div>
              <h3 className="text-lg font-semibold text-gray-900 mb-4">Breakdown per Kategori</h3>
              <div className="space-y-3">
                {currentData.categories?.map((category: any, index: number) => (
                  <div key={index} className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center">
                      <div className="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                      <span className="font-medium text-gray-900">{category.name}</span>
                    </div>
                    <div className="text-right">
                      <p className="font-semibold text-gray-900">{category.count} aset</p>
                      <p className="text-sm text-gray-600">{category.value}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        )}

        {/* Risk Analysis Report */}
        {selectedReport === 'risk-analysis' && (
          <div className="space-y-6">
            {/* Risk Stats */}
            <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
              <div className="bg-red-50 p-6 rounded-lg">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-medium text-red-600">Total Risiko</p>
                    <p className="text-2xl font-bold text-red-900">{currentData.totalRisks}</p>
                  </div>
                  <PieChart className="h-8 w-8 text-red-600" />
                </div>
              </div>
              <div className="bg-orange-50 p-6 rounded-lg">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-medium text-orange-600">Kritis</p>
                    <p className="text-2xl font-bold text-orange-900">{currentData.criticalRisks}</p>
                  </div>
                  <TrendingUp className="h-8 w-8 text-orange-600" />
                </div>
              </div>
              <div className="bg-yellow-50 p-6 rounded-lg">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-medium text-yellow-600">Tinggi</p>
                    <p className="text-2xl font-bold text-yellow-900">{currentData.highRisks}</p>
                  </div>
                  <TrendingUp className="h-8 w-8 text-yellow-600" />
                </div>
              </div>
              <div className="bg-green-50 p-6 rounded-lg">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-medium text-green-600">Dimitigasi</p>
                    <p className="text-2xl font-bold text-green-900">{currentData.mitigatedRisks}</p>
                  </div>
                  <TrendingDown className="h-8 w-8 text-green-600" />
                </div>
              </div>
            </div>

            {/* Risk Categories */}
            <div>
              <h3 className="text-lg font-semibold text-gray-900 mb-4">Distribusi Risiko per Kategori</h3>
              <div className="space-y-3">
                {currentData.riskCategories?.map((category: any, index: number) => (
                  <div key={index} className="p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center justify-between mb-2">
                      <span className="font-medium text-gray-900">{category.name}</span>
                      <span className="text-sm text-gray-600">{category.count} risiko ({category.percentage}%)</span>
                    </div>
                    <div className="w-full bg-gray-200 rounded-full h-2">
                      <div 
                        className="bg-blue-500 h-2 rounded-full"
                        style={{ width: `${category.percentage}%` }}
                      ></div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        )}

        {/* Other Reports Placeholder */}
        {(selectedReport === 'maintenance-report' || selectedReport === 'compliance-report') && (
          <div className="text-center py-12">
            <FileText className="h-16 w-16 text-gray-400 mx-auto mb-4" />
            <h3 className="text-lg font-semibold text-gray-900 mb-2">Laporan Sedang Dikembangkan</h3>
            <p className="text-gray-600">Fitur laporan ini akan segera tersedia dalam versi berikutnya.</p>
          </div>
        )}
      </div>
    </div>
  );
};

export default Reports;
