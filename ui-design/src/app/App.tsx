import { useState } from "react";
import {
  LayoutDashboard, Package, RefreshCcw, Tag, History,
  ShoppingCart, Clock, FileText, LogOut, Menu, X,
  Search, Plus, TrendingUp, AlertTriangle,
  Printer, Eye, Banknote, ShoppingBag,
  ChevronRight, User, Check, Edit,
} from "lucide-react";

// ─── Types ───────────────────────────────────────────────────────────────────

type Page =
  | "login" | "dashboard" | "products" | "restock"
  | "price-adjustment" | "stock-history" | "cashier"
  | "pending" | "sales-history";

type Role = "admin" | "cashier";

interface Product {
  id: number;
  name: string;
  category: string;
  stock: number;
  unit: string;
  packSize: number;
  costPrice: number;
  sellPrice: number;
}

interface CartItem {
  product: Product;
  qty: number;
}

interface SaleTx {
  invoice: string;
  customer: string;
  cashier: string;
  items: number;
  total: number;
  paid: number;
  status: "lunas" | "piutang";
  date: string;
}

interface PendingTx {
  code: string;
  customer: string;
  cashier: string;
  items: number;
  total: number;
  savedAt: string;
}

// ─── Sample data ──────────────────────────────────────────────────────────────

const PRODUCTS: Product[] = [
  { id: 1, name: "Beras Premium 5kg", category: "Bahan Pokok", stock: 150, unit: "karung", packSize: 5, costPrice: 65000, sellPrice: 72000 },
  { id: 2, name: "Minyak Goreng Bimoli 2L", category: "Minyak", stock: 80, unit: "botol", packSize: 12, costPrice: 28000, sellPrice: 32000 },
  { id: 3, name: "Gula Pasir Gulaku 1kg", category: "Bahan Pokok", stock: 120, unit: "kg", packSize: 10, costPrice: 13500, sellPrice: 15000 },
  { id: 4, name: "Tepung Terigu Segitiga 1kg", category: "Bahan Pokok", stock: 60, unit: "kg", packSize: 10, costPrice: 10000, sellPrice: 12000 },
  { id: 5, name: "Telur Ayam 1kg", category: "Protein", stock: 45, unit: "kg", packSize: 1, costPrice: 26000, sellPrice: 29000 },
  { id: 6, name: "Sabun Mandi Lifebuoy", category: "Kebersihan", stock: 8, unit: "pcs", packSize: 36, costPrice: 4500, sellPrice: 5500 },
  { id: 7, name: "Indomie Goreng", category: "Mie Instan", stock: 200, unit: "pcs", packSize: 40, costPrice: 2800, sellPrice: 3500 },
  { id: 8, name: "Kecap Manis ABC 135ml", category: "Bumbu", stock: 35, unit: "botol", packSize: 24, costPrice: 6500, sellPrice: 8000 },
  { id: 9, name: "Susu Beruang 189ml", category: "Minuman", stock: 48, unit: "kaleng", packSize: 30, costPrice: 8000, sellPrice: 10000 },
  { id: 10, name: "Deterjen Rinso 800g", category: "Kebersihan", stock: 25, unit: "pcs", packSize: 12, costPrice: 18000, sellPrice: 22000 },
];

const SALES: SaleTx[] = [
  { invoice: "INV-240616-001", customer: "Ibu Sari Dewi", cashier: "Rizky", items: 5, total: 127500, paid: 150000, status: "lunas", date: "16/06/2026 09:15" },
  { invoice: "INV-240616-002", customer: "Pak Budi Santoso", cashier: "Rizky", items: 3, total: 89000, paid: 89000, status: "lunas", date: "16/06/2026 10:30" },
  { invoice: "INV-240616-003", customer: "Bu Dewi Rahayu", cashier: "Ani", items: 8, total: 215000, paid: 100000, status: "piutang", date: "16/06/2026 11:45" },
  { invoice: "INV-240615-021", customer: "Pak Agus Setiawan", cashier: "Rizky", items: 2, total: 47000, paid: 47000, status: "lunas", date: "15/06/2026 14:20" },
  { invoice: "INV-240615-020", customer: "Toko Sejahtera", cashier: "Ani", items: 12, total: 485000, paid: 300000, status: "piutang", date: "15/06/2026 13:10" },
];

const PENDING: PendingTx[] = [
  { code: "PND-001", customer: "Bu Ratna Sari", cashier: "Rizky", items: 4, total: 96500, savedAt: "16/06/2026 11:20" },
  { code: "PND-002", customer: "Pak Hendra Wijaya", cashier: "Ani", items: 2, total: 43000, savedAt: "16/06/2026 12:05" },
];

const formatRp = (n: number) =>
  new Intl.NumberFormat("id-ID", { style: "currency", currency: "IDR", minimumFractionDigits: 0 }).format(n);

// ─── Logo ─────────────────────────────────────────────────────────────────────

function Logo({ size = 36, showText = true, light = false }: { size?: number; showText?: boolean; light?: boolean }) {
  const bg = light ? "white" : "#166534";
  const fg = light ? "#166534" : "white";
  const dot = light ? "#f59e0b" : "#fcd34d";
  return (
    <div className="flex items-center gap-2.5 shrink-0">
      <svg width={size} height={size} viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="40" height="40" rx="10" fill={bg} />
        <path d="M8 30 C8 30 12 16 20 16 C28 16 32 30 32 30" stroke={fg} strokeWidth="2.5" strokeLinecap="round" fill="none" />
        <path d="M14 23 L20 16 L26 23" stroke={fg} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" fill="none" />
        <circle cx="20" cy="11" r="4" fill={dot} />
        <path d="M10 33 H30" stroke={fg} strokeWidth="2.5" strokeLinecap="round" />
      </svg>
      {showText && (
        <div>
          <div className={`text-sm font-extrabold leading-none ${light ? "text-white" : "text-green-800"}`}>Toko Rizky</div>
          <div className={`text-[10px] font-semibold leading-none mt-0.5 tracking-wide ${light ? "text-green-100" : "text-green-600"}`}>SISTEM POS</div>
        </div>
      )}
    </div>
  );
}

// ─── Badge ────────────────────────────────────────────────────────────────────

function StatusBadge({ status }: { status: "lunas" | "piutang" | "pending" | "aktif" | "rendah" | "restock" | "penjualan" }) {
  const styles: Record<string, string> = {
    lunas: "bg-green-100 text-green-700 border border-green-200",
    piutang: "bg-red-100 text-red-700 border border-red-200",
    pending: "bg-amber-100 text-amber-700 border border-amber-200",
    aktif: "bg-green-100 text-green-700 border border-green-200",
    rendah: "bg-red-100 text-red-700 border border-red-200",
    restock: "bg-emerald-100 text-emerald-700 border border-emerald-200",
    penjualan: "bg-blue-100 text-blue-700 border border-blue-200",
  };
  const labels: Record<string, string> = {
    lunas: "Lunas", piutang: "Piutang", pending: "Pending",
    aktif: "Aktif", rendah: "Stok Rendah", restock: "Restock", penjualan: "Penjualan",
  };
  return (
    <span className={`inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold ${styles[status]}`}>
      {labels[status]}
    </span>
  );
}

// ─── Login ────────────────────────────────────────────────────────────────────

function LoginPage({ onLogin }: { onLogin: (role: Role) => void }) {
  const [email, setEmail] = useState("admin@tokorizky.com");
  const [password, setPassword] = useState("••••••••");
  const [role, setRole] = useState<Role>("admin");

  return (
    <div className="min-h-screen bg-gradient-to-br from-green-900 via-green-700 to-emerald-600 flex items-center justify-center p-4">
      {/* Decorative circles */}
      <div className="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2 pointer-events-none" />
      <div className="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2 pointer-events-none" />

      <div className="w-full max-w-sm relative z-10">
        {/* Brand card */}
        <div className="flex flex-col items-center mb-5 py-6 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20 px-6">
          <Logo size={52} showText={false} light />
          <h1 className="text-white text-2xl font-extrabold mt-3 tracking-tight">Toko Rizky</h1>
          <p className="text-green-100 text-sm mt-1 font-medium">Point of Sale System</p>
        </div>

        {/* Login form */}
        <div className="bg-white rounded-2xl p-6 shadow-2xl">
          <h2 className="text-slate-800 font-extrabold text-lg mb-5">Masuk ke Sistem</h2>
          <div className="space-y-4">
            <div>
              <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Email</label>
              <input
                type="email"
                value={email}
                onChange={e => setEmail(e.target.value)}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-slate-50"
              />
            </div>
            <div>
              <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Password</label>
              <input
                type="password"
                value={password}
                onChange={e => setPassword(e.target.value)}
                className="w-full px-4 py-3 rounded-xl border border-slate-200 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-slate-50"
              />
            </div>
            <div>
              <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Masuk Sebagai</label>
              <div className="grid grid-cols-2 gap-2">
                {(["admin", "cashier"] as Role[]).map(r => (
                  <button
                    key={r}
                    type="button"
                    onClick={() => setRole(r)}
                    className={`py-3 rounded-xl text-sm font-bold border-2 transition-all ${
                      role === r
                        ? "border-green-600 bg-green-50 text-green-700"
                        : "border-slate-200 text-slate-500 hover:border-slate-300"
                    }`}
                  >
                    {r === "admin" ? "Admin" : "Kasir"}
                  </button>
                ))}
              </div>
            </div>
            <button
              onClick={() => onLogin(role)}
              className="w-full bg-green-600 hover:bg-green-700 active:bg-green-800 text-white font-extrabold py-3.5 rounded-xl transition-colors text-sm mt-1 shadow-lg shadow-green-600/30"
            >
              Masuk
            </button>
          </div>
          <p className="text-center text-xs text-slate-400 mt-5">Toko Rizky © 2026 · v2.1.0</p>
        </div>
      </div>
    </div>
  );
}

// ─── Sidebar ──────────────────────────────────────────────────────────────────

const ADMIN_NAV = [
  { id: "dashboard", label: "Dashboard", icon: LayoutDashboard },
  { id: "products", label: "Manajemen Barang", icon: Package },
  { id: "restock", label: "Restock Barang", icon: RefreshCcw },
  { id: "price-adjustment", label: "Penyesuaian Harga", icon: Tag },
  { id: "stock-history", label: "Riwayat Stok", icon: History },
];

const CASHIER_NAV = [
  { id: "cashier", label: "Kasir / Transaksi", icon: ShoppingCart },
  { id: "pending", label: "Transaksi Pending", icon: Clock },
  { id: "sales-history", label: "Riwayat Penjualan", icon: FileText },
];

function Sidebar({
  role, currentPage, onNavigate, onLogout, open, onClose,
}: {
  role: Role; currentPage: Page; onNavigate: (p: Page) => void;
  onLogout: () => void; open: boolean; onClose: () => void;
}) {
  const groups =
    role === "admin"
      ? [
          { label: "Admin", items: ADMIN_NAV },
          { label: "Kasir", items: CASHIER_NAV },
        ]
      : [{ label: "Kasir", items: CASHIER_NAV }];

  return (
    <>
      {open && (
        <div className="fixed inset-0 bg-black/50 z-30 lg:hidden" onClick={onClose} />
      )}
      <aside
        className={`
          fixed top-0 left-0 h-full w-64 z-40 flex flex-col
          bg-green-900
          transform transition-transform duration-300 ease-in-out
          ${open ? "translate-x-0" : "-translate-x-full"}
          lg:translate-x-0 lg:static lg:z-auto
        `}
      >
        {/* Brand */}
        <div className="px-4 py-4 border-b border-white/10 flex items-center justify-between">
          <Logo showText light size={34} />
          <button onClick={onClose} className="lg:hidden text-white/60 hover:text-white p-1">
            <X size={18} />
          </button>
        </div>

        {/* Role pill */}
        <div className="px-4 py-2.5 bg-green-950/40">
          <span className="text-[10px] font-bold text-green-300 uppercase tracking-widest">
            {role === "admin" ? "Administrator" : "Kasir"}
          </span>
        </div>

        {/* Nav */}
        <nav className="flex-1 overflow-y-auto py-3 px-2 space-y-4">
          {groups.map(group => (
            <div key={group.label}>
              <div className="px-3 mb-1.5">
                <span className="text-[10px] font-bold text-green-400 uppercase tracking-widest">{group.label}</span>
              </div>
              {group.items.map(item => {
                const Icon = item.icon;
                const active = currentPage === item.id;
                return (
                  <button
                    key={item.id}
                    onClick={() => { onNavigate(item.id as Page); onClose(); }}
                    className={`
                      w-full flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5
                      text-sm font-semibold transition-all text-left
                      ${active
                        ? "bg-white text-green-800 shadow-sm"
                        : "text-green-100 hover:bg-white/10 hover:text-white"
                      }
                    `}
                  >
                    <Icon size={17} className={active ? "text-green-700" : "opacity-80"} />
                    <span>{item.label}</span>
                  </button>
                );
              })}
            </div>
          ))}
        </nav>

        {/* User footer */}
        <div className="p-3 border-t border-white/10">
          <div className="flex items-center gap-3 px-3 py-2 mb-1">
            <div className="w-8 h-8 rounded-full bg-green-600 flex items-center justify-center shrink-0">
              <User size={15} className="text-white" />
            </div>
            <div className="overflow-hidden">
              <div className="text-sm font-bold text-white truncate">Rizky Admin</div>
              <div className="text-xs text-green-300">{role === "admin" ? "Administrator" : "Kasir"}</div>
            </div>
          </div>
          <button
            onClick={onLogout}
            className="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-green-200 hover:bg-red-500/20 hover:text-red-200 transition-all"
          >
            <LogOut size={16} />
            Keluar
          </button>
        </div>
      </aside>
    </>
  );
}

// ─── Page header ──────────────────────────────────────────────────────────────

function PageHeader({ title, subtitle, onMenuClick }: { title: string; subtitle?: string; onMenuClick: () => void }) {
  return (
    <div className="flex items-center gap-3 mb-6">
      <button
        onClick={onMenuClick}
        className="lg:hidden p-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 shrink-0"
      >
        <Menu size={18} />
      </button>
      <div>
        <h1 className="text-xl font-extrabold text-slate-900 tracking-tight leading-tight">{title}</h1>
        {subtitle && <p className="text-sm text-slate-500 mt-0.5">{subtitle}</p>}
      </div>
    </div>
  );
}

// ─── Dashboard ────────────────────────────────────────────────────────────────

function DashboardPage({ onMenuClick }: { onMenuClick: () => void }) {
  const stats = [
    { label: "Penjualan Hari Ini", value: formatRp(963500), icon: Banknote, color: "bg-green-500", note: "+12% dari kemarin" },
    { label: "Transaksi Hari Ini", value: "28 Transaksi", icon: ShoppingBag, color: "bg-blue-500", note: "+5 transaksi" },
    { label: "Total Piutang", value: formatRp(300000), icon: AlertTriangle, color: "bg-red-500", note: "3 pelanggan" },
    { label: "Stok Hampir Habis", value: "2 Barang", icon: AlertTriangle, color: "bg-amber-500", note: "Perlu restock" },
    { label: "Restock Bulan Ini", value: formatRp(2450000), icon: RefreshCcw, color: "bg-purple-500", note: "8 invoice" },
    { label: "Keuntungan Sementara", value: formatRp(387200), icon: TrendingUp, color: "bg-emerald-600", note: "Bulan ini" },
  ];

  return (
    <div>
      <PageHeader title="Dashboard" subtitle="Selamat datang, Rizky! Ini ringkasan toko hari ini." onMenuClick={onMenuClick} />

      <div className="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
        {stats.map((s, i) => {
          const Icon = s.icon;
          return (
            <div key={i} className="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
              <div className="flex items-start justify-between mb-4">
                <div className={`p-2.5 rounded-xl ${s.color} shadow-sm`}>
                  <Icon size={20} className="text-white" />
                </div>
                <span className="text-xs text-slate-400 font-medium bg-slate-50 px-2 py-1 rounded-lg">{s.note}</span>
              </div>
              <div className="text-2xl font-extrabold text-slate-900 mb-1 tracking-tight">{s.value}</div>
              <div className="text-sm text-slate-500 font-medium">{s.label}</div>
            </div>
          );
        })}
      </div>

      <div className="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div className="flex items-center justify-between px-5 py-4 border-b border-slate-100">
          <h2 className="font-extrabold text-slate-900">Transaksi Terakhir</h2>
          <span className="text-xs text-green-600 font-bold cursor-pointer hover:text-green-700">Lihat semua →</span>
        </div>

        <div className="hidden md:block overflow-x-auto">
          <table className="w-full">
            <thead>
              <tr className="bg-slate-50/80 border-b border-slate-100">
                {["Invoice", "Pelanggan", "Kasir", "Total", "Status", "Tanggal"].map(h => (
                  <th key={h} className={`text-xs font-bold text-slate-500 px-5 py-3 uppercase tracking-wide ${h === "Total" ? "text-right" : "text-left"}`}>{h}</th>
                ))}
              </tr>
            </thead>
            <tbody>
              {SALES.map(tx => (
                <tr key={tx.invoice} className="border-b border-slate-50 hover:bg-slate-50/60 transition-colors">
                  <td className="px-5 py-3 text-xs font-mono text-slate-500">{tx.invoice}</td>
                  <td className="px-5 py-3 text-sm font-semibold text-slate-800">{tx.customer}</td>
                  <td className="px-5 py-3 text-sm text-slate-500">{tx.cashier}</td>
                  <td className="px-5 py-3 text-sm font-extrabold text-slate-900 text-right">{formatRp(tx.total)}</td>
                  <td className="px-5 py-3"><StatusBadge status={tx.status} /></td>
                  <td className="px-5 py-3 text-xs text-slate-400">{tx.date}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div className="md:hidden divide-y divide-slate-100">
          {SALES.map(tx => (
            <div key={tx.invoice} className="px-4 py-3.5">
              <div className="flex items-start justify-between mb-1.5">
                <div>
                  <div className="text-sm font-bold text-slate-900">{tx.customer}</div>
                  <div className="text-xs text-slate-400 font-mono mt-0.5">{tx.invoice}</div>
                </div>
                <StatusBadge status={tx.status} />
              </div>
              <div className="flex items-center justify-between mt-1">
                <span className="text-xs text-slate-400">{tx.date} · {tx.cashier}</span>
                <span className="text-sm font-extrabold text-slate-900">{formatRp(tx.total)}</span>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

// ─── Products ─────────────────────────────────────────────────────────────────

function ProductsPage({ onMenuClick }: { onMenuClick: () => void }) {
  const [search, setSearch] = useState("");
  const filtered = PRODUCTS.filter(p =>
    p.name.toLowerCase().includes(search.toLowerCase()) ||
    p.category.toLowerCase().includes(search.toLowerCase())
  );

  return (
    <div>
      <PageHeader title="Manajemen Barang" subtitle="Kelola daftar produk dan stok toko" onMenuClick={onMenuClick} />

      <div className="flex flex-col sm:flex-row gap-3 mb-5">
        <div className="relative flex-1">
          <Search size={15} className="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
          <input
            type="text"
            placeholder="Cari nama barang atau kategori..."
            value={search}
            onChange={e => setSearch(e.target.value)}
            className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white"
          />
        </div>
        <button className="flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-colors shadow-sm shadow-green-600/20">
          <Plus size={16} /> Tambah Barang
        </button>
      </div>

      <div className="hidden md:block bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table className="w-full">
          <thead>
            <tr className="bg-slate-50/80 border-b border-slate-100">
              {["Nama Barang", "Kategori", "Stok", "Harga Modal", "Harga Jual", "Status", "Aksi"].map((h, i) => (
                <th key={h} className={`text-xs font-bold text-slate-500 px-4 py-3 uppercase tracking-wide ${[2, 3, 4].includes(i) ? "text-right" : "text-left"}`}>{h}</th>
              ))}
            </tr>
          </thead>
          <tbody>
            {filtered.map(p => (
              <tr key={p.id} className="border-b border-slate-50 hover:bg-slate-50/60 transition-colors">
                <td className="px-4 py-3 text-sm font-semibold text-slate-900">{p.name}</td>
                <td className="px-4 py-3 text-sm text-slate-500">{p.category}</td>
                <td className={`px-4 py-3 text-sm font-bold text-right ${p.stock < 10 ? "text-red-600" : "text-slate-700"}`}>
                  {p.stock} {p.unit}
                </td>
                <td className="px-4 py-3 text-sm text-slate-500 text-right">{formatRp(p.costPrice)}</td>
                <td className="px-4 py-3 text-sm font-bold text-green-700 text-right">{formatRp(p.sellPrice)}</td>
                <td className="px-4 py-3">
                  <StatusBadge status={p.stock < 10 ? "rendah" : "aktif"} />
                </td>
                <td className="px-4 py-3">
                  <button className="flex items-center gap-1.5 text-xs text-blue-600 hover:text-blue-700 font-bold">
                    <Edit size={13} /> Edit
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <div className="md:hidden space-y-3">
        {filtered.map(p => (
          <div key={p.id} className="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
            <div className="flex items-start justify-between mb-3">
              <div>
                <div className="font-bold text-slate-900 text-sm">{p.name}</div>
                <div className="text-xs text-slate-400 mt-0.5">{p.category}</div>
              </div>
              <StatusBadge status={p.stock < 10 ? "rendah" : "aktif"} />
            </div>
            <div className="grid grid-cols-3 gap-2 mb-3">
              <div className="bg-slate-50 rounded-xl p-2 text-center">
                <div className="text-xs text-slate-400 mb-0.5">Stok</div>
                <div className={`text-sm font-extrabold ${p.stock < 10 ? "text-red-600" : "text-slate-800"}`}>{p.stock}</div>
              </div>
              <div className="bg-slate-50 rounded-xl p-2 text-center">
                <div className="text-xs text-slate-400 mb-0.5">Modal</div>
                <div className="text-xs font-bold text-slate-700">{formatRp(p.costPrice)}</div>
              </div>
              <div className="bg-green-50 rounded-xl p-2 text-center">
                <div className="text-xs text-green-600 mb-0.5">Jual</div>
                <div className="text-xs font-extrabold text-green-700">{formatRp(p.sellPrice)}</div>
              </div>
            </div>
            <button className="w-full border border-slate-200 rounded-xl py-2.5 text-sm text-slate-700 font-bold hover:bg-slate-50 flex items-center justify-center gap-2">
              <Edit size={14} /> Edit Barang
            </button>
          </div>
        ))}
      </div>
    </div>
  );
}

// ─── Restock ──────────────────────────────────────────────────────────────────

function RestockPage({ onMenuClick }: { onMenuClick: () => void }) {
  const [items, setItems] = useState([{ prodId: 1, qty: 10, buyPrice: 65000, profit: 7000 }]);
  const addItem = () => setItems(prev => [...prev, { prodId: 1, qty: 1, buyPrice: 0, profit: 0 }]);
  const removeItem = (i: number) => setItems(prev => prev.filter((_, idx) => idx !== i));

  return (
    <div>
      <PageHeader title="Restock Barang" subtitle="Catat pembelian dan penambahan stok barang" onMenuClick={onMenuClick} />

      <div className="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
          <div>
            <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">No. Invoice Restock</label>
            <input defaultValue="RST-20260616-001" className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-slate-50" />
          </div>
          <div>
            <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Tanggal Restock</label>
            <input type="date" defaultValue="2026-06-16" className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-slate-50" />
          </div>
          <div className="sm:col-span-2">
            <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Nama PT / Tempat Beli</label>
            <input placeholder="Contoh: PT Indofood Distribusi Makmur" className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-slate-50" />
          </div>
        </div>

        <div className="border-t border-slate-100 pt-5">
          <div className="flex items-center justify-between mb-4">
            <h3 className="font-extrabold text-slate-800">Daftar Barang Restock</h3>
            <button onClick={addItem} className="flex items-center gap-1.5 text-sm text-green-600 font-bold hover:text-green-700">
              <Plus size={15} /> Tambah Barang
            </button>
          </div>

          <div className="space-y-3">
            {items.map((item, i) => (
              <div key={i} className="bg-slate-50 rounded-2xl p-4 relative border border-slate-100">
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  <div>
                    <label className="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wide">Nama Barang</label>
                    <select className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                      {PRODUCTS.map(p => <option key={p.id} value={p.id}>{p.name}</option>)}
                    </select>
                  </div>
                  <div>
                    <label className="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wide">Jumlah</label>
                    <input type="number" defaultValue={item.qty} className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white" />
                  </div>
                  <div>
                    <label className="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wide">Harga Beli/pcs</label>
                    <input type="number" defaultValue={item.buyPrice} className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white" />
                  </div>
                  <div>
                    <label className="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wide">Keuntungan/pcs</label>
                    <input type="number" defaultValue={item.profit} className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white" />
                  </div>
                </div>
                {items.length > 1 && (
                  <button onClick={() => removeItem(i)} className="absolute top-3 right-3 w-7 h-7 rounded-full bg-red-100 text-red-500 hover:bg-red-200 flex items-center justify-center">
                    <X size={14} />
                  </button>
                )}
              </div>
            ))}
          </div>
        </div>

        <div className="flex flex-col-reverse sm:flex-row gap-3 mt-6 pt-5 border-t border-slate-100">
          <button className="flex-1 sm:flex-none sm:w-32 border-2 border-slate-200 text-slate-600 font-bold px-6 py-3 rounded-xl text-sm hover:bg-slate-50">
            Batal
          </button>
          <button className="flex-1 bg-green-600 hover:bg-green-700 text-white font-extrabold px-6 py-3 rounded-xl text-sm shadow-sm shadow-green-600/20">
            Simpan Restock
          </button>
        </div>
      </div>
    </div>
  );
}

// ─── Price Adjustment ─────────────────────────────────────────────────────────

function PriceAdjustmentPage({ onMenuClick }: { onMenuClick: () => void }) {
  const history = [
    { product: "Beras Premium 5kg", oldPrice: 70000, newPrice: 72000, reason: "Kenaikan harga supplier", admin: "Rizky", date: "15/06/2026" },
    { product: "Minyak Goreng Bimoli 2L", oldPrice: 30000, newPrice: 32000, reason: "Penyesuaian HPP", admin: "Rizky", date: "10/06/2026" },
    { product: "Gula Pasir Gulaku 1kg", oldPrice: 14000, newPrice: 15000, reason: "Harga pasar naik", admin: "Admin", date: "08/06/2026" },
  ];

  return (
    <div>
      <PageHeader title="Penyesuaian Harga" subtitle="Ubah harga jual produk dan lihat riwayatnya" onMenuClick={onMenuClick} />

      <div className="grid grid-cols-1 lg:grid-cols-5 gap-5">
        <div className="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
          <h3 className="font-extrabold text-slate-900 mb-4">Form Ubah Harga</h3>
          <div className="space-y-4">
            <div>
              <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Pilih Barang</label>
              <select className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-slate-50">
                {PRODUCTS.map(p => <option key={p.id}>{p.name}</option>)}
              </select>
            </div>
            <div className="bg-green-50 rounded-xl p-4 border border-green-100">
              <div className="flex justify-between text-sm mb-1.5">
                <span className="text-slate-500">Harga Modal</span>
                <span className="font-bold text-slate-700">{formatRp(65000)}</span>
              </div>
              <div className="flex justify-between text-sm">
                <span className="text-slate-500">Harga Jual Saat Ini</span>
                <span className="font-extrabold text-green-700">{formatRp(72000)}</span>
              </div>
            </div>
            <div>
              <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Harga Jual Baru</label>
              <input type="number" placeholder="Masukkan harga baru" className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-slate-50" />
            </div>
            <div>
              <label className="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Alasan Perubahan</label>
              <textarea rows={3} placeholder="Contoh: Kenaikan harga dari supplier..." className="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-slate-50 resize-none" />
            </div>
            <button className="w-full bg-green-600 hover:bg-green-700 text-white font-extrabold py-3.5 rounded-xl text-sm shadow-sm shadow-green-600/20">
              Simpan Perubahan Harga
            </button>
          </div>
        </div>

        <div className="lg:col-span-3 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
          <div className="px-5 py-4 border-b border-slate-100">
            <h3 className="font-extrabold text-slate-900">Riwayat Perubahan Harga</h3>
          </div>
          <div className="divide-y divide-slate-50">
            {history.map((h, i) => (
              <div key={i} className="px-5 py-4 hover:bg-slate-50/50 transition-colors">
                <div className="flex items-start justify-between mb-2">
                  <div className="font-bold text-slate-900 text-sm">{h.product}</div>
                  <span className="text-xs text-slate-400 bg-slate-100 px-2 py-0.5 rounded-lg">{h.date}</span>
                </div>
                <div className="flex items-center gap-3 mb-2">
                  <span className="text-sm text-red-400 line-through font-semibold">{formatRp(h.oldPrice)}</span>
                  <ChevronRight size={14} className="text-slate-300" />
                  <span className="text-sm font-extrabold text-green-700">{formatRp(h.newPrice)}</span>
                  <span className="text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-lg">
                    +{formatRp(h.newPrice - h.oldPrice)}
                  </span>
                </div>
                <div className="text-xs text-slate-400">
                  <span className="text-blue-600 font-semibold">{h.admin}</span> · {h.reason}
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}

// ─── Stock History ────────────────────────────────────────────────────────────

function StockHistoryPage({ onMenuClick }: { onMenuClick: () => void }) {
  const [modal, setModal] = useState<number | null>(null);

  const history = [
    { id: 1, invoice: "RST-240616-001", type: "restock" as const, source: "PT Indofood Distribusi", note: "Restock mingguan", items: 3, officer: "Rizky", date: "16/06/2026" },
    { id: 2, invoice: "INV-240616-001", type: "penjualan" as const, source: "Kasir - Rizky", note: "Transaksi normal", items: 5, officer: "Rizky", date: "16/06/2026" },
    { id: 3, invoice: "RST-240615-003", type: "restock" as const, source: "CV Bersama Jaya", note: "Restock minyak goreng", items: 2, officer: "Rizky", date: "15/06/2026" },
    { id: 4, invoice: "INV-240615-021", type: "penjualan" as const, source: "Kasir - Ani", note: "Transaksi normal", items: 4, officer: "Ani", date: "15/06/2026" },
  ];

  const selected = history.find(h => h.id === modal);

  return (
    <div>
      <PageHeader title="Riwayat Stok" subtitle="Rekap semua pergerakan stok barang" onMenuClick={onMenuClick} />

      <div className="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div className="flex items-center gap-3 px-5 py-4 border-b border-slate-100">
          <div className="relative flex-1">
            <Search size={15} className="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
            <input placeholder="Cari invoice..." className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-slate-50" />
          </div>
        </div>

        <div className="hidden md:block">
          <table className="w-full">
            <thead>
              <tr className="bg-slate-50/80 border-b border-slate-100">
                {["Invoice", "Jenis", "Sumber", "Jml Barang", "Petugas", "Tanggal", "Aksi"].map((h, i) => (
                  <th key={h} className={`text-xs font-bold text-slate-500 px-5 py-3 uppercase tracking-wide ${i === 3 ? "text-center" : "text-left"}`}>{h}</th>
                ))}
              </tr>
            </thead>
            <tbody>
              {history.map(h => (
                <tr key={h.id} className="border-b border-slate-50 hover:bg-slate-50/60">
                  <td className="px-5 py-3 text-xs font-mono text-slate-500">{h.invoice}</td>
                  <td className="px-5 py-3"><StatusBadge status={h.type} /></td>
                  <td className="px-5 py-3 text-sm text-slate-600">{h.source}</td>
                  <td className="px-5 py-3 text-sm font-bold text-center text-slate-800">{h.items}</td>
                  <td className="px-5 py-3 text-sm text-slate-500">{h.officer}</td>
                  <td className="px-5 py-3 text-xs text-slate-400">{h.date}</td>
                  <td className="px-5 py-3">
                    <button onClick={() => setModal(h.id)} className="flex items-center gap-1.5 text-xs text-blue-600 font-bold hover:text-blue-700">
                      <Eye size={13} /> Lihat
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div className="md:hidden divide-y divide-slate-100">
          {history.map(h => (
            <div key={h.id} className="px-4 py-3.5">
              <div className="flex items-start justify-between mb-2">
                <div>
                  <div className="text-xs font-mono text-slate-400">{h.invoice}</div>
                  <div className="text-sm font-semibold text-slate-800 mt-0.5">{h.source}</div>
                </div>
                <StatusBadge status={h.type} />
              </div>
              <div className="flex items-center justify-between">
                <span className="text-xs text-slate-400">{h.date} · {h.officer} · {h.items} barang</span>
                <button onClick={() => setModal(h.id)} className="text-xs text-blue-600 font-bold">Lihat Detail</button>
              </div>
            </div>
          ))}
        </div>
      </div>

      {modal && selected && (
        <div className="fixed inset-0 bg-black/50 z-50 flex items-end sm:items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-md max-h-[85vh] overflow-y-auto shadow-2xl">
            <div className="flex items-center justify-between px-5 py-4 border-b border-slate-100">
              <h3 className="font-extrabold text-slate-900">Detail Riwayat Stok</h3>
              <button onClick={() => setModal(null)} className="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200">
                <X size={16} />
              </button>
            </div>
            <div className="p-5">
              <div className="grid grid-cols-2 gap-3 mb-5">
                {[
                  ["Invoice", selected.invoice],
                  ["Jenis", selected.type],
                  ["Sumber", selected.source],
                  ["Keterangan", selected.note],
                  ["Petugas", selected.officer],
                  ["Tanggal", selected.date],
                ].map(([k, v]) => (
                  <div key={k} className={k === "Sumber" || k === "Keterangan" ? "col-span-2" : ""}>
                    <div className="text-xs font-bold text-slate-400 uppercase tracking-wide mb-0.5">{k}</div>
                    <div className="text-sm font-semibold text-slate-800">{v}</div>
                  </div>
                ))}
              </div>

              <div className="border-t border-slate-100 pt-4">
                <div className="text-xs font-bold text-slate-400 uppercase tracking-wide mb-3">Daftar Barang</div>
                <div className="space-y-2">
                  {PRODUCTS.slice(0, selected.items).map(p => (
                    <div key={p.id} className="flex items-center justify-between bg-slate-50 rounded-xl px-4 py-2.5">
                      <div>
                        <div className="text-sm font-semibold text-slate-800">{p.name}</div>
                        <div className="text-xs text-slate-400">{p.unit}</div>
                      </div>
                      <span className={`text-sm font-extrabold ${selected.type === "restock" ? "text-green-600" : "text-red-500"}`}>
                        {selected.type === "restock" ? "+" : "-"}5 {p.unit}
                      </span>
                    </div>
                  ))}
                </div>
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

// ─── Cashier ──────────────────────────────────────────────────────────────────

function CashierPage({ onMenuClick }: { onMenuClick: () => void }) {
  const [cart, setCart] = useState<CartItem[]>([]);
  const [search, setSearch] = useState("");
  const [customer, setCustomer] = useState("");
  const [discount, setDiscount] = useState(0);
  const [pay1, setPay1] = useState(0);
  const [pay2, setPay2] = useState(0);
  const [receipt, setReceipt] = useState(false);

  const filtered = PRODUCTS.filter(p =>
    p.name.toLowerCase().includes(search.toLowerCase()) ||
    p.category.toLowerCase().includes(search.toLowerCase())
  );

  const addToCart = (p: Product) => {
    setCart(prev => {
      const ex = prev.find(i => i.product.id === p.id);
      if (ex) return prev.map(i => i.product.id === p.id ? { ...i, qty: i.qty + 1 } : i);
      return [...prev, { product: p, qty: 1 }];
    });
  };

  const updateQty = (id: number, qty: number) => {
    if (qty <= 0) setCart(prev => prev.filter(i => i.product.id !== id));
    else setCart(prev => prev.map(i => i.product.id === id ? { ...i, qty } : i));
  };

  const subtotal = cart.reduce((s, i) => s + i.product.sellPrice * i.qty, 0);
  const total = subtotal - discount;
  const totalPaid = pay1 + pay2;
  const change = totalPaid - total;

  const breakdown = (qty: number, pack: number) => {
    if (pack <= 1 || qty < pack) return null;
    const packs = Math.floor(qty / pack);
    const rem = qty % pack;
    return `= ${packs} pack${rem > 0 ? ` + ${rem} pcs` : ""}`;
  };

  return (
    <div className="flex flex-col xl:flex-row gap-5 min-h-full">
      {/* Left: product picker */}
      <div className="flex-1 min-w-0">
        <div className="flex items-center gap-3 mb-4">
          <button onClick={onMenuClick} className="xl:hidden p-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 shrink-0">
            <Menu size={18} />
          </button>
          <div className="relative flex-1">
            <Search size={15} className="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
            <input
              value={search}
              onChange={e => setSearch(e.target.value)}
              placeholder="Cari barang..."
              className="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white"
            />
          </div>
        </div>

        <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
          {filtered.map(p => {
            const inCart = cart.find(i => i.product.id === p.id);
            return (
              <button
                key={p.id}
                onClick={() => addToCart(p)}
                className={`bg-white rounded-2xl border shadow-sm p-3 text-left hover:shadow-md transition-all group relative ${
                  inCart ? "border-green-400 ring-2 ring-green-100" : "border-slate-100 hover:border-green-300"
                }`}
              >
                {inCart && (
                  <div className="absolute top-2 right-2 w-5 h-5 rounded-full bg-green-600 flex items-center justify-center">
                    <span className="text-white text-[10px] font-extrabold">{inCart.qty}</span>
                  </div>
                )}
                <div className="w-full h-16 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl mb-2.5 flex items-center justify-center">
                  <ShoppingBag size={24} className="text-green-400 group-hover:text-green-500 transition-colors" />
                </div>
                <div className="text-xs font-bold text-slate-900 leading-tight mb-1.5 line-clamp-2">{p.name}</div>
                <div className="text-sm font-extrabold text-green-700">{formatRp(p.sellPrice)}</div>
                <div className={`text-xs mt-0.5 font-medium ${p.stock < 10 ? "text-red-500" : "text-slate-400"}`}>
                  Stok: {p.stock}
                </div>
              </button>
            );
          })}
        </div>
      </div>

      {/* Right: cart + payment */}
      <div className="w-full xl:w-80 2xl:w-96 bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col">
        <div className="px-4 py-3.5 border-b border-slate-100 bg-slate-50/80">
          <h2 className="font-extrabold text-slate-900 text-sm flex items-center gap-2">
            <ShoppingCart size={16} className="text-green-600" />
            Ringkasan Belanja
            {cart.length > 0 && (
              <span className="ml-auto bg-green-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                {cart.reduce((s, i) => s + i.qty, 0)} item
              </span>
            )}
          </h2>
        </div>

        <div className="flex-1 overflow-y-auto max-h-52 xl:max-h-none">
          {cart.length === 0 ? (
            <div className="flex flex-col items-center justify-center py-12 text-slate-300">
              <ShoppingCart size={36} />
              <p className="text-sm mt-2 font-medium">Belum ada barang dipilih</p>
            </div>
          ) : (
            <div className="divide-y divide-slate-50">
              {cart.map(item => {
                const bd = breakdown(item.qty, item.product.packSize);
                return (
                  <div key={item.product.id} className="px-4 py-3">
                    <div className="flex items-start gap-2">
                      <div className="flex-1 min-w-0">
                        <div className="text-xs font-bold text-slate-900 leading-tight">{item.product.name}</div>
                        <div className="text-xs text-slate-400 mt-0.5">{formatRp(item.product.sellPrice)} / pcs</div>
                        {bd && <div className="text-xs text-blue-500 font-semibold mt-0.5">{item.qty} pcs {bd}</div>}
                      </div>
                      <div className="flex flex-col items-end gap-1.5 shrink-0">
                        <div className="text-xs font-extrabold text-slate-900">{formatRp(item.product.sellPrice * item.qty)}</div>
                        <div className="flex items-center gap-1 bg-slate-100 rounded-lg p-0.5">
                          <button onClick={() => updateQty(item.product.id, item.qty - 1)} className="w-6 h-6 flex items-center justify-center text-slate-600 hover:text-red-500 font-extrabold text-base rounded-md hover:bg-white transition-all">-</button>
                          <span className="text-xs font-extrabold text-slate-800 w-5 text-center">{item.qty}</span>
                          <button onClick={() => updateQty(item.product.id, item.qty + 1)} className="w-6 h-6 flex items-center justify-center text-slate-600 hover:text-green-600 font-extrabold text-base rounded-md hover:bg-white transition-all">+</button>
                        </div>
                      </div>
                    </div>
                  </div>
                );
              })}
            </div>
          )}
        </div>

        <div className="border-t border-slate-100 p-4 space-y-3">
          <div>
            <label className="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wide">Pelanggan</label>
            <input value={customer} onChange={e => setCustomer(e.target.value)} placeholder="Nama pelanggan / umum" className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-green-500" />
          </div>

          <div className="bg-slate-50 rounded-xl p-3 space-y-2 border border-slate-100">
            <div className="flex justify-between text-sm text-slate-600">
              <span>Subtotal</span><span className="font-semibold">{formatRp(subtotal)}</span>
            </div>
            <div className="flex justify-between text-sm text-slate-600 items-center">
              <span>Diskon (Rp)</span>
              <input type="number" value={discount || ""} onChange={e => setDiscount(Number(e.target.value))} placeholder="0" className="w-28 text-right px-2 py-1 rounded-lg border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-green-500 bg-white" />
            </div>
            <div className="flex justify-between font-extrabold text-slate-900 text-base border-t border-slate-200 pt-2">
              <span>Total</span><span className="text-green-700">{formatRp(total)}</span>
            </div>
          </div>

          <div className="grid grid-cols-2 gap-2">
            <div>
              <label className="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wide">Bayar 1 (Tunai)</label>
              <input type="number" value={pay1 || ""} onChange={e => setPay1(Number(e.target.value))} placeholder="0" className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
            <div>
              <label className="block text-xs font-bold text-slate-500 mb-1 uppercase tracking-wide">Bayar 2 (Transfer)</label>
              <input type="number" value={pay2 || ""} onChange={e => setPay2(Number(e.target.value))} placeholder="0" className="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
          </div>

          {totalPaid > 0 && (
            <div className={`rounded-xl p-3 flex justify-between items-center font-bold text-sm ${change >= 0 ? "bg-green-50 text-green-700 border border-green-100" : "bg-red-50 text-red-600 border border-red-100"}`}>
              <span>{change >= 0 ? "Kembalian" : "Piutang"}</span>
              <span className="text-base">{formatRp(Math.abs(change))}</span>
            </div>
          )}

          <div className="grid grid-cols-2 gap-2 pt-1">
            <button className="w-full bg-amber-400 hover:bg-amber-500 active:bg-amber-600 text-white font-extrabold py-3.5 rounded-xl text-xs flex items-center justify-center gap-1.5 transition-colors">
              <Clock size={14} /> Simpan Sementara
            </button>
            <button
              onClick={() => cart.length > 0 && setReceipt(true)}
              className={`w-full font-extrabold py-3.5 rounded-xl text-xs flex items-center justify-center gap-1.5 transition-colors ${
                cart.length > 0
                  ? "bg-green-600 hover:bg-green-700 active:bg-green-800 text-white shadow-sm shadow-green-600/20"
                  : "bg-slate-100 text-slate-400 cursor-not-allowed"
              }`}
            >
              <Check size={14} /> Simpan Transaksi
            </button>
          </div>
        </div>
      </div>

      {/* Receipt */}
      {receipt && (
        <div className="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-xs shadow-2xl max-h-[90vh] overflow-y-auto">
            <div className="p-5">
              <div className="flex flex-col items-center mb-4 pb-4 border-b-2 border-dashed border-slate-200">
                <Logo size={36} showText={false} light={false} />
                <div className="font-extrabold text-slate-900 text-lg mt-2">Toko Rizky</div>
                <div className="text-xs text-slate-400 text-center">Jl. Pasar Raya No. 12, Jakarta Selatan</div>
                <div className="text-xs text-slate-400">Telp: 021-1234567</div>
              </div>

              <div className="pb-3 border-b border-dashed border-slate-200 space-y-1 text-xs">
                <div className="flex justify-between"><span className="text-slate-500">Invoice</span><span className="font-mono font-bold text-slate-800">INV-240616-029</span></div>
                <div className="flex justify-between"><span className="text-slate-500">Tanggal</span><span className="text-slate-700">16/06/2026 13:45</span></div>
                <div className="flex justify-between"><span className="text-slate-500">Kasir</span><span className="text-slate-700">Rizky</span></div>
                <div className="flex justify-between"><span className="text-slate-500">Pelanggan</span><span className="text-slate-700">{customer || "Umum"}</span></div>
              </div>

              <div className="py-3 border-b border-dashed border-slate-200 space-y-2">
                {cart.map(item => (
                  <div key={item.product.id} className="flex justify-between text-xs">
                    <div className="flex-1 pr-3">
                      <div className="text-slate-800 font-medium">{item.product.name}</div>
                      <div className="text-slate-400">{item.qty} × {formatRp(item.product.sellPrice)}</div>
                    </div>
                    <div className="font-bold text-slate-800 shrink-0">{formatRp(item.product.sellPrice * item.qty)}</div>
                  </div>
                ))}
              </div>

              <div className="py-3 border-b border-dashed border-slate-200 space-y-1 text-xs">
                <div className="flex justify-between"><span className="text-slate-500">Subtotal</span><span className="font-semibold">{formatRp(subtotal)}</span></div>
                {discount > 0 && <div className="flex justify-between text-red-500"><span>Diskon</span><span>-{formatRp(discount)}</span></div>}
                <div className="flex justify-between font-extrabold text-slate-900 text-sm"><span>Total</span><span>{formatRp(total)}</span></div>
                <div className="flex justify-between text-slate-500"><span>Bayar</span><span>{formatRp(totalPaid)}</span></div>
                <div className={`flex justify-between font-extrabold ${change >= 0 ? "text-green-700" : "text-red-600"}`}>
                  <span>{change >= 0 ? "Kembalian" : "Piutang"}</span>
                  <span>{formatRp(Math.abs(change))}</span>
                </div>
              </div>

              <div className="pt-3 text-center text-xs text-slate-400 leading-relaxed">
                Terima kasih atas kunjungan Anda!<br />
                Barang yang telah dibeli tidak dapat dikembalikan.
              </div>
            </div>

            <div className="flex gap-2 px-5 pb-5">
              <button onClick={() => setReceipt(false)} className="flex-1 border-2 border-slate-200 text-slate-600 font-bold py-3 rounded-xl text-sm hover:bg-slate-50">
                Tutup
              </button>
              <button className="flex-1 bg-green-600 hover:bg-green-700 text-white font-extrabold py-3 rounded-xl text-sm flex items-center justify-center gap-2">
                <Printer size={15} /> Cetak
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

// ─── Pending Transactions ─────────────────────────────────────────────────────

function PendingPage({ onMenuClick, onNavigate }: { onMenuClick: () => void; onNavigate: (p: Page) => void }) {
  return (
    <div>
      <PageHeader title="Transaksi Pending" subtitle="Daftar transaksi yang disimpan sementara" onMenuClick={onMenuClick} />

      <div className="hidden md:block bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table className="w-full">
          <thead>
            <tr className="bg-slate-50/80 border-b border-slate-100">
              {["Kode Pending", "Pelanggan", "Kasir", "Jml Item", "Total Sementara", "Waktu Simpan", "Aksi"].map((h, i) => (
                <th key={h} className={`text-xs font-bold text-slate-500 px-5 py-3 uppercase tracking-wide ${i === 3 ? "text-center" : i === 4 ? "text-right" : "text-left"}`}>{h}</th>
              ))}
            </tr>
          </thead>
          <tbody>
            {PENDING.map(p => (
              <tr key={p.code} className="border-b border-slate-50 hover:bg-slate-50/60">
                <td className="px-5 py-3">
                  <span className="font-mono font-extrabold text-amber-600">{p.code}</span>
                </td>
                <td className="px-5 py-3 text-sm font-semibold text-slate-900">{p.customer}</td>
                <td className="px-5 py-3 text-sm text-slate-500">{p.cashier}</td>
                <td className="px-5 py-3 text-sm font-bold text-center text-slate-800">{p.items}</td>
                <td className="px-5 py-3 text-sm font-extrabold text-right text-slate-900">{formatRp(p.total)}</td>
                <td className="px-5 py-3 text-xs text-slate-400">{p.savedAt}</td>
                <td className="px-5 py-3">
                  <div className="flex items-center gap-2">
                    <button onClick={() => onNavigate("cashier")} className="flex items-center gap-1 text-xs bg-green-100 text-green-700 font-bold px-3 py-1.5 rounded-lg hover:bg-green-200">
                      <ChevronRight size={12} /> Lanjutkan
                    </button>
                    <button className="flex items-center gap-1 text-xs bg-red-100 text-red-600 font-bold px-3 py-1.5 rounded-lg hover:bg-red-200">
                      <X size={12} /> Batalkan
                    </button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <div className="md:hidden space-y-3">
        {PENDING.map(p => (
          <div key={p.code} className="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
            <div className="flex items-start justify-between mb-1">
              <div>
                <div className="font-mono font-extrabold text-amber-600 text-sm">{p.code}</div>
                <div className="text-sm font-bold text-slate-900 mt-0.5">{p.customer}</div>
                <div className="text-xs text-slate-400">{p.cashier} · {p.savedAt}</div>
              </div>
              <div className="text-right">
                <div className="text-lg font-extrabold text-slate-900">{formatRp(p.total)}</div>
                <div className="text-xs text-slate-400">{p.items} item</div>
              </div>
            </div>
            <div className="grid grid-cols-2 gap-2 mt-4">
              <button
                onClick={() => onNavigate("cashier")}
                className="w-full bg-green-600 hover:bg-green-700 text-white font-extrabold py-3 rounded-xl text-sm flex items-center justify-center gap-1.5"
              >
                <ChevronRight size={15} /> Lanjutkan
              </button>
              <button className="w-full border-2 border-red-200 text-red-500 font-extrabold py-3 rounded-xl text-sm flex items-center justify-center gap-1.5 hover:bg-red-50">
                <X size={15} /> Batalkan
              </button>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

// ─── Sales History ────────────────────────────────────────────────────────────

function SalesHistoryPage({ onMenuClick }: { onMenuClick: () => void }) {
  const [receipt, setReceipt] = useState<SaleTx | null>(null);

  return (
    <div>
      <PageHeader title="Riwayat Penjualan" subtitle="Rekap semua transaksi penjualan" onMenuClick={onMenuClick} />

      <div className="flex flex-col sm:flex-row gap-3 mb-5">
        <div className="relative flex-1">
          <Search size={15} className="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
          <input placeholder="Cari invoice atau pelanggan..." className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white" />
        </div>
        <input type="date" className="px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white" />
      </div>

      <div className="hidden md:block bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <table className="w-full">
          <thead>
            <tr className="bg-slate-50/80 border-b border-slate-100">
              {["Invoice", "Pelanggan", "Kasir", "Total", "Status", "Tanggal", "Aksi"].map((h, i) => (
                <th key={h} className={`text-xs font-bold text-slate-500 px-5 py-3 uppercase tracking-wide ${i === 3 ? "text-right" : "text-left"}`}>{h}</th>
              ))}
            </tr>
          </thead>
          <tbody>
            {SALES.map(tx => (
              <tr key={tx.invoice} className="border-b border-slate-50 hover:bg-slate-50/60">
                <td className="px-5 py-3 text-xs font-mono text-slate-500">{tx.invoice}</td>
                <td className="px-5 py-3 text-sm font-semibold text-slate-900">{tx.customer}</td>
                <td className="px-5 py-3 text-sm text-slate-500">{tx.cashier}</td>
                <td className="px-5 py-3 text-sm font-extrabold text-slate-900 text-right">{formatRp(tx.total)}</td>
                <td className="px-5 py-3"><StatusBadge status={tx.status} /></td>
                <td className="px-5 py-3 text-xs text-slate-400">{tx.date}</td>
                <td className="px-5 py-3">
                  <button onClick={() => setReceipt(tx)} className="flex items-center gap-1.5 text-xs text-blue-600 font-bold hover:text-blue-700">
                    <Eye size={13} /> Lihat Nota
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <div className="md:hidden space-y-3">
        {SALES.map(tx => (
          <div key={tx.invoice} className="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
            <div className="flex items-start justify-between mb-2">
              <div>
                <div className="font-bold text-slate-900 text-sm">{tx.customer}</div>
                <div className="font-mono text-xs text-slate-400">{tx.invoice}</div>
                <div className="text-xs text-slate-400 mt-0.5">{tx.date} · {tx.cashier}</div>
              </div>
              <div className="text-right space-y-1">
                <div className="text-lg font-extrabold text-slate-900">{formatRp(tx.total)}</div>
                <StatusBadge status={tx.status} />
              </div>
            </div>
            <button onClick={() => setReceipt(tx)} className="mt-3 w-full border-2 border-slate-200 text-slate-700 font-bold py-3 rounded-xl text-sm flex items-center justify-center gap-2 hover:bg-slate-50">
              <Printer size={15} /> Lihat Nota
            </button>
          </div>
        ))}
      </div>

      {receipt && (
        <div className="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl w-full max-w-xs shadow-2xl max-h-[90vh] overflow-y-auto">
            <div className="p-5">
              <div className="flex flex-col items-center mb-4 pb-4 border-b-2 border-dashed border-slate-200">
                <Logo size={36} showText={false} />
                <div className="font-extrabold text-slate-900 text-lg mt-2">Toko Rizky</div>
                <div className="text-xs text-slate-400 text-center">Jl. Pasar Raya No. 12, Jakarta Selatan</div>
              </div>

              <div className="pb-3 border-b border-dashed border-slate-200 space-y-1 text-xs">
                <div className="flex justify-between"><span className="text-slate-500">Invoice</span><span className="font-mono font-bold">{receipt.invoice}</span></div>
                <div className="flex justify-between"><span className="text-slate-500">Tanggal</span><span>{receipt.date}</span></div>
                <div className="flex justify-between"><span className="text-slate-500">Kasir</span><span>{receipt.cashier}</span></div>
                <div className="flex justify-between"><span className="text-slate-500">Pelanggan</span><span>{receipt.customer}</span></div>
              </div>

              <div className="py-3 border-b border-dashed border-slate-200 space-y-2">
                {PRODUCTS.slice(0, receipt.items).map(p => (
                  <div key={p.id} className="flex justify-between text-xs">
                    <div>
                      <div className="text-slate-800">{p.name}</div>
                      <div className="text-slate-400">2 × {formatRp(p.sellPrice)}</div>
                    </div>
                    <span className="font-bold text-slate-800">{formatRp(p.sellPrice * 2)}</span>
                  </div>
                ))}
              </div>

              <div className="py-3 border-b border-dashed border-slate-200 space-y-1 text-xs">
                <div className="flex justify-between font-extrabold text-slate-900 text-sm"><span>Total</span><span>{formatRp(receipt.total)}</span></div>
                <div className="flex justify-between text-slate-500"><span>Bayar</span><span>{formatRp(receipt.paid)}</span></div>
                <div className={`flex justify-between font-extrabold ${receipt.status === "lunas" ? "text-green-700" : "text-red-600"}`}>
                  <span>{receipt.status === "lunas" ? "Kembalian" : "Piutang"}</span>
                  <span>{formatRp(Math.abs(receipt.paid - receipt.total))}</span>
                </div>
              </div>

              <div className="pt-3 text-center text-xs text-slate-400">Terima kasih atas kunjungan Anda!</div>
            </div>
            <div className="flex gap-2 px-5 pb-5">
              <button onClick={() => setReceipt(null)} className="flex-1 border-2 border-slate-200 text-slate-600 font-bold py-3 rounded-xl text-sm">Tutup</button>
              <button className="flex-1 bg-green-600 hover:bg-green-700 text-white font-extrabold py-3 rounded-xl text-sm flex items-center justify-center gap-2">
                <Printer size={15} /> Cetak
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

// ─── App Root ─────────────────────────────────────────────────────────────────

export default function App() {
  const [page, setPage] = useState<Page>("login");
  const [role, setRole] = useState<Role>("admin");
  const [sidebarOpen, setSidebarOpen] = useState(false);

  const handleLogin = (r: Role) => {
    setRole(r);
    setPage(r === "admin" ? "dashboard" : "cashier");
  };

  if (page === "login") {
    return <LoginPage onLogin={handleLogin} />;
  }

  const openMenu = () => setSidebarOpen(true);

  const currentPage = (() => {
    switch (page) {
      case "dashboard": return <DashboardPage onMenuClick={openMenu} />;
      case "products": return <ProductsPage onMenuClick={openMenu} />;
      case "restock": return <RestockPage onMenuClick={openMenu} />;
      case "price-adjustment": return <PriceAdjustmentPage onMenuClick={openMenu} />;
      case "stock-history": return <StockHistoryPage onMenuClick={openMenu} />;
      case "cashier": return <CashierPage onMenuClick={openMenu} />;
      case "pending": return <PendingPage onMenuClick={openMenu} onNavigate={setPage} />;
      case "sales-history": return <SalesHistoryPage onMenuClick={openMenu} />;
      default: return <DashboardPage onMenuClick={openMenu} />;
    }
  })();

  return (
    <div
      className="flex h-screen overflow-hidden"
      style={{ fontFamily: "'Plus Jakarta Sans', 'Inter', sans-serif", backgroundColor: "#f8fafc" }}
    >
      <Sidebar
        role={role}
        currentPage={page}
        onNavigate={setPage}
        onLogout={() => setPage("login")}
        open={sidebarOpen}
        onClose={() => setSidebarOpen(false)}
      />

      <main className="flex-1 overflow-y-auto">
        <div className="p-4 sm:p-6 max-w-7xl mx-auto min-h-full">
          {currentPage}
        </div>
      </main>
    </div>
  );
}
