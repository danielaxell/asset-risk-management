import React from 'react';
import { 
  TrendingUp, 
  TrendingDown, 
  Package, 
  Shield, 
  AlertTriangle,
  CheckCircle,
  DollarSign
} from 'lucide-react';

const Dashboard: React.FC = () => {
  const stats = [
    {
      title: 'Total Aset',
      value: '1,247',
      change: '+12%',
      trend: 'up',
      icon: Package,
      color: 'bg-blue-500'
    },
    {
      title: 'Risiko Aktif',
      value: '23',
      change: '-8%',
      trend: 'down',
      icon: Shield,
      color: 'bg-red-500'
    },
    {
      title: 'Nilai Total Aset',
      value: 'Rp 2.4M',
      change: '+5%',
      trend: 'up',
      icon: DollarSign,
      color: 'bg-green-500'
    },
    {
      title: 'Compliance Rate',
      value: '94%',
      change: '+2%',
      trend: 'up',
      icon: CheckCircle,
      color: 'bg-emerald-500'
    }
  ];  

  const recentAssets = [
    {
      id: 1,
      name: 'Server Database Utama',
      category: 'IT Infrastructure',
      value: 'Rp 45,000,000',
      status: 'active',
      lastUpdated: '2 jam lalu'
    },
    {
      id: 2,
      name: 'Kendaraan Operasional',
      category: 'Transportation',
      value: 'Rp 120,000,000',
      status: 'maintenance',
      lastUpdated: '1 hari lalu'
    },
    {
      id: 3,
      name: 'Peralatan Produksi',
      category: 'Manufacturing',
      value: 'Rp 85,000,000',
      status: 'active',
      lastUpdated: '3 jam lalu'
    }
  ];

  const recentRisks = [
    {
      id: 1,
      title: 'Keamanan Siber',
      level: 'high',
      probability: 75,
      impact: 'Critical',
      lastAssessed: '1 hari lalu'
    },
    {
      id: 2,
      title: 'Kegagalan Peralatan',
      level: 'medium',
      probability: 45,
      impact: 'Moderate',
      lastAssessed: '2 hari lalu'
    },
    {
      id: 3,
      title: 'Bencana Alam',
      level: 'low',
      probability: 15,
      impact: 'High',
      lastAssessed: '1 minggu lalu'
    }
  ];

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'active':
        return 'bg-green-100 text-green-800';
      case 'maintenance':
        return 'bg-yellow-100 text-yellow-800';
      case 'inactive':
        return 'bg-gray-100 text-gray-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  };

  const getRiskColor = (level: string) => {
    switch (level) {
      case 'high':
        return 'bg-red-100 text-red-800';
      case 'medium':
        return 'bg-yellow-100 text-yellow-800';
      case 'low':
        return 'bg-green-100 text-green-800';
      default:
        return 'bg-gray-100 text-gray-800';
    }
  };

  return (
    <div className="p-6 max-w-6xl mx-auto">
      {/* Header */}
      <div className="mb-6">
        <h1 className="text-2xl font-bold text-gray-900 mb-1">Dashboard</h1>
        <p className="text-gray-600">Selamat datang di sistem manajemen aset dan risiko</p>
      </div>

      {/* Stats Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {stats.map((stat, index) => {
          const Icon = stat.icon;
          return (
            <div key={index} className="bg-white rounded-lg shadow border border-gray-200 p-4">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-sm text-gray-600 mb-1">{stat.title}</p>
                  <p className="text-xl font-bold text-gray-900">{stat.value}</p>
                  <div className="flex items-center mt-1">
                    {stat.trend === 'up' ? (
                      <TrendingUp className="h-3 w-3 text-green-500 mr-1" />
                    ) : (
                      <TrendingDown className="h-3 w-3 text-red-500 mr-1" />
                    )}
                    <span className={`text-xs ${
                      stat.trend === 'up' ? 'text-green-600' : 'text-red-600'
                    }`}>
                      {stat.change}
                    </span>
                  </div>
                </div>
                <div className={`${stat.color} p-2 rounded-lg`}>
                  <Icon className="h-5 w-5 text-white" />
                </div>
              </div>
            </div>
          );
        })}
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Recent Assets */}
        <div className="bg-white rounded-lg shadow border border-gray-200">
          <div className="p-4 border-b border-gray-200">
            <h2 className="text-lg font-semibold text-gray-900">Aset Terbaru</h2>
          </div>
          <div className="p-4">
            <div className="space-y-3">
              {recentAssets.map((asset) => (
                <div key={asset.id} className="flex items-center justify-between p-3 bg-gray-50 rounded">
                  <div className="flex-1">
                    <h3 className="font-medium text-gray-900 text-sm">{asset.name}</h3>
                    <p className="text-xs text-gray-600">{asset.category}</p>
                    <p className="text-xs text-gray-500">{asset.lastUpdated}</p>
                  </div>
                  <div className="text-right">
                    <p className="font-semibold text-gray-900 text-sm">{asset.value}</p>
                    <span className={`inline-flex px-2 py-1 text-xs font-medium rounded ${getStatusColor(asset.status)}`}>
                      {asset.status === 'active' ? 'Aktif' : asset.status === 'maintenance' ? 'Maintenance' : 'Tidak Aktif'}
                    </span>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>

        {/* Recent Risks */}
        <div className="bg-white rounded-lg shadow border border-gray-200">
          <div className="p-4 border-b border-gray-200">
            <h2 className="text-lg font-semibold text-gray-900">Risiko Terbaru</h2>
          </div>
          <div className="p-4">
            <div className="space-y-3">
              {recentRisks.map((risk) => (
                <div key={risk.id} className="p-3 bg-gray-50 rounded">
                  <div className="flex items-start justify-between mb-2">
                    <h3 className="font-medium text-gray-900 text-sm">{risk.title}</h3>
                    <span className={`inline-flex px-2 py-1 text-xs font-medium rounded ${getRiskColor(risk.level)}`}>
                      {risk.level === 'high' ? 'Tinggi' : risk.level === 'medium' ? 'Sedang' : 'Rendah'}
                    </span>
                  </div>
                  <div className="flex items-center justify-between text-xs text-gray-600 mb-2">
                    <span>Probabilitas: {risk.probability}%</span>
                    <span>Dampak: {risk.impact}</span>
                  </div>
                  <div className="w-full bg-gray-200 rounded-full h-1.5">
                    <div 
                      className={`h-1.5 rounded-full ${
                        risk.level === 'high' ? 'bg-red-500' : 
                        risk.level === 'medium' ? 'bg-yellow-500' : 'bg-green-500'
                      }`}
                      style={{ width: `${risk.probability}%` }}
                    ></div>
                  </div>
                  <p className="text-xs text-gray-500 mt-1">{risk.lastAssessed}</p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>

      {/* Activity Feed */}
      <div className="mt-6 bg-white rounded-lg shadow border border-gray-200">
        <div className="p-4 border-b border-gray-200">
          <h2 className="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h2>
        </div>
        <div className="p-4">
          <div className="space-y-3">
            <div className="flex items-center space-x-3">
              <div className="p-2 bg-blue-100 rounded">
                <Package className="h-4 w-4 text-blue-600" />
              </div>
              <div className="flex-1">
                <p className="text-sm font-medium text-gray-900">Aset baru ditambahkan: Server Database Utama</p>
                <p className="text-xs text-gray-500">2 jam lalu</p>
              </div>
            </div>
            <div className="flex items-center space-x-3">
              <div className="p-2 bg-red-100 rounded">
                <AlertTriangle className="h-4 w-4 text-red-600" />
              </div>
              <div className="flex-1">
                <p className="text-sm font-medium text-gray-900">Risiko keamanan siber dinilai ulang</p>
                <p className="text-xs text-gray-500">4 jam lalu</p>
              </div>
            </div>
            <div className="flex items-center space-x-3">
              <div className="p-2 bg-green-100 rounded">
                <CheckCircle className="h-4 w-4 text-green-600" />
              </div>
              <div className="flex-1">
                <p className="text-sm font-medium text-gray-900">Maintenance kendaraan operasional selesai</p>
                <p className="text-xs text-gray-500">1 hari lalu</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Dashboard;
