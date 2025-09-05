import React, { useState } from 'react';
import { 
  Download, 
  Calendar, 
  FileText, 
  BarChart3, 
  PieChart, 
  TrendingUp,
  Filter,
  RefreshCw
} from 'lucide-react';

const Reports: React.FC = () => {
  const [selectedReport, setSelectedReport] = useState('asset-summary');
  const [dateRange, setDateRange] = useState('last-30-days');

  const reportTypes = [
    {
      id: 'asset-summary',
      name: 'Ringkasan Aset',
      description: 'Laporan lengkap tentang semua aset dan kondisinya',
      icon: BarChart3
    },
    {
      id: 'risk-assessment',
      name: 'Penilaian Risiko',
      description: 'Analisis komprehensif risiko dan tingkat probabilitasnya',
      icon: PieChart
    },
    {
      id: 'financial-overview',
      name: 'Gambaran Finansial',
      description: 'Laporan nilai aset dan proyeksi keuangan',
      icon: TrendingUp
    },
    {
      id: 'compliance-report',
      name: 'Laporan Kepatuhan',
      description: 'Status kepatuhan terhadap regulasi dan standar',
      icon: FileText
    }
  ];

  const assetByCategory = [
    { category: 'IT Infrastructure', count: 45, value: 'Rp 850M', percentage: 35 },
    { category: 'Transportation', count: 12, value: 'Rp 480M', percentage: 20 },
    { category: 'Manufacturing', count: 28, value: 'Rp 720M', percentage: 30 },
    { category: 'HVAC', count: 15, value: 'Rp 180M', percentage: 7.5 },
    { category: 'Power Systems', count: 8, value: 'Rp 170M', percentage: 7.5 }
  ];

  const riskByLevel = [
    { level: 'Kritis', count: 3, percentage: 13 },
    { level: 'Tinggi', count: 8, percentage: 35 },
    { level: 'Sedang', count: 9, percentage: 39 },
    { level: 'Rendah', count: 3, percentage: 13 }
  ];

  return (
    <div className="p-8 max-w-7xl mx-auto">
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
        <div>
          <h1 className="text-3xl font-bold text-gray-900 mb-2">Laporan</h1>
          <p className="text-gray-600">Generate dan analisis laporan aset dan risiko</p>
        </div>
        <div className="mt-4 sm:mt-0 flex space-x-3">
          <button className="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
            <RefreshCw className="h-4 w-4 mr-2" />
            Refresh
          </button>
          <button className="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors duration-200">
            <Download className="h-4 w-4 mr-2" />
            Export PDF
          </button>
        </div>
      </div>

      {/* Report Selection */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {reportTypes.map((report) => {
          const Icon = report.icon;
          return (
            <div
              key={report.id}
              onClick={() => setSelectedReport(report.id)}
              className={`p-6 rounded-xl border-2 cursor-pointer transition-all duration-200 ${
                selectedReport === report.id
                  ? 'border-blue-500 bg-blue-50'
                  : 'border-gray-200 bg-white hover:border-gray-300'
              }`}
            >
              <div className={`p-3 rounded-lg mb-4 ${
                selectedReport === report.id ? 'bg-blue-100' : 'bg-gray-100'
              }`}>
                <Icon className={`h-6 w-6 ${
                  selectedReport === report.id ? 'text-blue-600' : 'text-gray-600'
                }`} />
              </div>
              <h3 className="font-semibold text-gray-900 mb-2">{report.name}</h3>
              <p className="text-sm text-gray-600">{report.description}</p>
            </div>
          );
        })}
      </div>

      {/* Date Range Filter */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <div className="flex flex-col sm:flex-row gap-4 items-center">
          <div className="flex items-center space-x-2">
            <Calendar className="h-5 w-5 text-gray-400" />
            <span className="text-sm font-medium text-gray-700">Periode:</span>
          </div>
          <select
            value={dateRange}
            onChange={(e) => setDateRange(e.target.value)}
            className="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          >
            <option value="last-7-days">7 Hari Terakhir</option>
            <option value="last-30-days">30 Hari Terakhir</option>
            <option value="last-90-days">90 Hari Terakhir</option>
            <option value="last-year">Tahun Terakhir</option>
            <option value="custom">Kustom</option>
          </select>
          <button className="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
            <Filter className="h-4 w-4 mr-2" />
            Filter Lanjutan
          </button>
        </div>
      </div>

      {/* Report Content */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {/* Asset Distribution */}
        <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
          <h3 className="text-lg font-semibold text-gray-900 mb-6">Distribusi Aset per Kategori</h3>
          <div className="space-y-4">
            {assetByCategory.map((item, index) => (
              <div key={index} className="flex items-center justify-between">
                <div className="flex-1">
                  <div className="flex items-center justify-between mb-1">
                    <span className="text-sm font-medium text-gray-900">{item.category}</span>
                    <span className="text-sm text-gray-600">{item.count} aset</span>
                  </div>
                  <div className="w-full bg-gray-200 rounded-full h-2">
                    <div 
                      className="bg-blue-500 h-2 rounded-full transition-all duration-500"
                      style={{ width: `${item.percentage}%` }}
                    ></div>
                  </div>
                  <div className="flex items-center justify-between mt-1">
                    <span className="text-xs text-gray-500">{item.percentage}%</span>
                    <span className="text-xs font-medium text-gray-700">{item.value}</span>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Risk Distribution */}
        <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
          <h3 className="text-lg font-semibold text-gray-900 mb-6">Distribusi Risiko per Level</h3>
          <div className="space-y-4">
            {riskByLevel.map((item, index) => (
              <div key={index} className="flex items-center justify-between">
                <div className="flex-1">
                  <div className="flex items-center justify-between mb-1">
                    <span className="text-sm font-medium text-gray-900">{item.level}</span>
                    <span className="text-sm text-gray-600">{item.count} risiko</span>
                  </div>
                  <div className="w-full bg-gray-200 rounded-full h-2">
                    <div 
                      className={`h-2 rounded-full transition-all duration-500 ${
                        item.level === 'Kritis' ? 'bg-red-500' :
                        item.level === 'Tinggi' ? 'bg-orange-500' :
                        item.level === 'Sedang' ? 'bg-yellow-500' : 'bg-green-500'
                      }`}
                      style={{ width: `${item.percentage}%` }}
                    ></div>
                  </div>
                  <div className="flex items-center justify-between mt-1">
                    <span className="text-xs text-gray-500">{item.percentage}%</span>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Key Metrics */}
      <div className="mt-8 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 className="text-lg font-semibold text-gray-900 mb-6">Metrik Utama</h3>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div className="text-center">
            <div className="text-3xl font-bold text-blue-600 mb-2">94%</div>
            <div className="text-sm text-gray-600">Tingkat Kepatuhan</div>
          </div>
          <div className="text-center">
            <div className="text-3xl font-bold text-green-600 mb-2">2.4B</div>
            <div className="text-sm text-gray-600">Total Nilai Aset (Rp)</div>
          </div>
          <div className="text-center">
            <div className="text-3xl font-bold text-orange-600 mb-2">78%</div>
            <div className="text-sm text-gray-600">Tingkat Mitigasi Risiko</div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Reports;