import React, { useState } from 'react';
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer, AreaChart, Area } from 'recharts';
import { AlertTriangle, Package, TrendingUp, DollarSign, CheckCircle, ArrowRight, Activity } from 'lucide-react';

const App = () => {
  const [activeTab, setActiveTab] = useState('dashboard');

  // Données simulées (Le Dataset analysé)
  const data = [
    { name: 'Sem 1', consommation: 400, prediction: 420, stock: 800 },
    { name: 'Sem 2', consommation: 300, prediction: 350, stock: 500 },
    { name: 'Sem 3', consommation: 500, prediction: 480, stock: 300 }, // Alerte ici
    { name: 'Sem 4', consommation: null, prediction: 520, stock: 100 },
    { name: 'Sem 5', consommation: null, prediction: 450, stock: 650 }, // Après commande
  ];

  const criticalItems = [
    { id: 'CRIT-001', name: 'Pneu Caterpillar 797', stock: 5, status: 'Critique', reco: 12 },
    { id: 'CRIT-003', name: 'Réactif Flottation', stock: 450, status: 'Optimal', reco: 0 },
    { id: 'CRIT-005', name: 'Mèche Foreuse Souterraine', stock: 12, status: 'A commander', reco: 45 },
  ];

  return (
    <div className="min-h-screen bg-slate-50 font-sans text-slate-900">
      {/* Sidebar Nav */}
      <div className="flex">
        <aside className="w-64 bg-slate-900 h-screen sticky top-0 text-white p-6 shadow-xl">
          <div className="flex items-center gap-3 mb-10">
            <div className="bg-orange-500 p-2 rounded-lg">
              <Package size={24} />
            </div>
            <h1 className="text-xl font-bold tracking-tight">KAMOA STOCK <span className="text-orange-500">IA</span></h1>
          </div>
          
          <nav className="space-y-2">
            <button onClick={() => setActiveTab('dashboard')} className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg transition ${activeTab === 'dashboard' ? 'bg-orange-500 text-white' : 'hover:bg-slate-800 text-slate-400'}`}>
              <Activity size={20} /> Dashboard
            </button>
            <button onClick={() => setActiveTab('prediction')} className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg transition ${activeTab === 'prediction' ? 'bg-orange-500 text-white' : 'hover:bg-slate-800 text-slate-400'}`}>
              <TrendingUp size={20} /> Analyses IA
            </button>
            <button className="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:bg-slate-800">
              <DollarSign size={20} /> Optimisation Coûts
            </button>
          </nav>

          <div className="absolute bottom-10 left-6 right-6 p-4 bg-slate-800 rounded-xl border border-slate-700">
            <p className="text-xs text-slate-400 uppercase font-bold mb-2">Statut Service IA</p>
            <div className="flex items-center gap-2">
              <div className="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
              <span className="text-sm text-green-400">Python API Online</span>
            </div>
          </div>
        </aside>

        {/* Main Content */}
        <main className="flex-1 p-8">
          <header className="flex justify-between items-center mb-8">
            <div>
              <h2 className="text-2xl font-bold text-slate-800">Aide à la Décision</h2>
              <p className="text-slate-500">Optimisation basée sur les données JD Edwards</p>
            </div>
            <div className="flex gap-3">
              <div className="bg-white px-4 py-2 rounded-lg shadow-sm border border-slate-200 text-sm font-medium">
                Dernière synchro JDE: Aujourd'hui, 08:30
              </div>
              <button className="bg-slate-900 text-white px-6 py-2 rounded-lg hover:bg-slate-800 transition shadow-md">
                Exporter Rapport
              </button>
            </div>
          </header>

          {/* Stats Grid */}
          <div className="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <StatCard icon={<AlertTriangle className="text-red-500" />} title="Ruptures Prévues" value="12" sub="Articles critiques" />
            <StatCard icon={<TrendingUp className="text-blue-500" />} title="Précision IA" value="94.2%" sub="Modèle Random Forest" />
            <StatCard icon={<DollarSign className="text-green-500" />} title="Économie Estimée" value="$24.5k" sub="Ce mois-ci" />
            <StatCard icon={<Package className="text-orange-500" />} title="Total Articles" value="4,250" sub="Dans PostgreSQL" />
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {/* Chart Section */}
            <div className="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
              <h3 className="text-lg font-bold mb-6 flex items-center gap-2">
                <TrendingUp size={20} className="text-orange-500" /> 
                Prévisions de Consommation - Pneus Camion 797
              </h3>
              <div className="h-80 w-full">
                <ResponsiveContainer width="100%" height="100%">
                  <AreaChart data={data}>
                    <defs>
                      <linearGradient id="colorStock" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="5%" stopColor="#f97316" stopOpacity={0.1}/>
                        <stop offset="95%" stopColor="#f97316" stopOpacity={0}/>
                      </linearGradient>
                    </defs>
                    <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="#e2e8f0" />
                    <XAxis dataKey="name" axisLine={false} tickLine={false} />
                    <YAxis axisLine={false} tickLine={false} />
                    <Tooltip />
                    <Legend />
                    <Area type="monotone" dataKey="stock" stroke="#f97316" fillOpacity={1} fill="url(#colorStock)" name="Niveau de Stock" />
                    <Line type="monotone" dataKey="prediction" stroke="#3b82f6" strokeDasharray="5 5" name="Prédiction IA" />
                    <Line type="monotone" dataKey="consommation" stroke="#1e293b" strokeWidth={2} name="Consommation Réelle" />
                  </AreaChart>
                </ResponsiveContainer>
              </div>
            </div>

            {/* Recommendations Panel */}
            <div className="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
              <h3 className="text-lg font-bold mb-6">Matériels Critiques</h3>
              <div className="space-y-4">
                {criticalItems.map((item) => (
                  <div key={item.id} className="p-4 rounded-xl border border-slate-100 bg-slate-50 hover:border-orange-200 transition">
                    <div className="flex justify-between items-start mb-2">
                      <span className="text-xs font-bold text-slate-400">{item.id}</span>
                      <span className={`px-2 py-0.5 rounded text-[10px] font-bold uppercase ${
                        item.status === 'Critique' ? 'bg-red-100 text-red-600' : 
                        item.status === 'Optimal' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600'
                      }`}>
                        {item.status}
                      </span>
                    </div>
                    <h4 className="font-bold text-slate-800 mb-1">{item.name}</h4>
                    <p className="text-sm text-slate-500 mb-4">Stock actuel: {item.stock}</p>
                    
                    {item.reco > 0 && (
                      <div className="flex items-center justify-between">
                        <div className="flex items-center gap-1 text-orange-600 font-bold text-sm">
                          <ArrowRight size={14} /> Recommandé: {item.reco}
                        </div>
                        <button className="bg-orange-500 text-white p-2 rounded-lg hover:bg-orange-600 shadow-sm">
                          <CheckCircle size={16} />
                        </button>
                      </div>
                    )}
                  </div>
                ))}
              </div>
            </div>
          </div>
        </main>
      </div>
    </div>
  );
};

const StatCard = ({ icon, title, value, sub }) => (
  <div className="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
    <div className="bg-slate-50 w-10 h-10 rounded-lg flex items-center justify-center mb-4">
      {icon}
    </div>
    <h3 className="text-slate-500 text-sm font-medium">{title}</h3>
    <p className="text-2xl font-bold text-slate-900 mt-1">{value}</p>
    <p className="text-xs text-slate-400 mt-1">{sub}</p>
  </div>
);

export default App;
