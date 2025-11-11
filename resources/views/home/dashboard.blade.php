@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
      <!-- [ Main Content ] start -->
      <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Pengguna</h6>
              <h4 class="mb-3">{{ number_format($totalUsers) }} <span class="badge bg-light-primary border border-primary"><i
                    class="ti ti-users"></i></span></h4>
              <p class="mb-0 text-muted text-sm">Total pengguna terdaftar</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Produk</h6>
              <h4 class="mb-3">{{ number_format($totalProducts) }} <span class="badge bg-light-success border border-success"><i
                    class="ti ti-package"></i></span></h4>
              <p class="mb-0 text-muted text-sm">Total produk tersedia</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Pesanan</h6>
              <h4 class="mb-3">{{ number_format($totalOrders) }} <span class="badge bg-light-warning border border-warning"><i
                    class="ti ti-shopping-cart"></i></span></h4>
              <p class="mb-0 text-muted text-sm">Total pesanan masuk</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xl-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Total Penjualan</h6>
              <h4 class="mb-3">Rp {{ number_format($totalSales, 0, ',', '.') }} <span class="badge bg-light-danger border border-danger"><i
                    class="ti ti-currency-dollar"></i></span></h4>
              <p class="mb-0 text-muted text-sm">Total penjualan completed</p>
            </div>
          </div>
        </div>

        <div class="col-md-12 col-xl-8">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Revenue Overview</h5>
            <ul class="nav nav-pills justify-content-end mb-0" id="chart-tab-tab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="chart-tab-home-tab" data-bs-toggle="pill" data-bs-target="#chart-tab-home"
                  type="button" role="tab" aria-controls="chart-tab-home" aria-selected="true">Month</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="chart-tab-profile-tab" data-bs-toggle="pill"
                  data-bs-target="#chart-tab-profile" type="button" role="tab" aria-controls="chart-tab-profile"
                  aria-selected="false">Week</button>
              </li>
            </ul>
          </div>
          <div class="card">
            <div class="card-body">
              <div class="tab-content" id="chart-tab-tabContent">
                <div class="tab-pane" id="chart-tab-home" role="tabpanel" aria-labelledby="chart-tab-home-tab"
                  tabindex="0">
                  <div id="visitor-chart-1" data-revenue-monthly='@json($monthlyRevenue)'></div>
                </div>
                <div class="tab-pane show active" id="chart-tab-profile" role="tabpanel"
                  aria-labelledby="chart-tab-profile-tab" tabindex="0">
                  <div id="visitor-chart" data-revenue-weekly='@json($weeklyRevenue)'></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12 col-xl-4">
          <h5 class="mb-3">Daily Revenue</h5>
          <div class="card">
            <div class="card-body">
              <h6 class="mb-2 f-w-400 text-muted">Last 30 Days</h6>
              <h3 class="mb-3">Rp {{ number_format($dailyRevenue->sum('revenue'), 0, ',', '.') }}</h3>
              <div id="income-overview-chart" data-revenue-daily='@json($dailyRevenue)'></div>
            </div>
          </div>
        </div>

        <div class="col-md-12 col-xl-8">
          <h5 class="mb-3">Transaksi Terbaru</h5>
          <div class="card tbl-card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover table-borderless mb-0">
                  <thead>
                    <tr>
                      <th>ID TRANSAKSI</th>
                      <th>PEMBELI</th>
                      <th>TOTAL HARGA</th>
                      <th>STATUS</th>
                      <th>TANGGAL</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($recentTransactions as $transaction)
                    <tr>
                      <td><a href="#" class="text-muted">#{{ $transaction->id }}</a></td>
                      <td>{{ $transaction->user->name ?? 'N/A' }}</td>
                      <td>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                      <td>
                        @if($transaction->status == 'completed')
                          <span class="d-flex align-items-center gap-2"><i class="fas fa-circle text-success f-10 m-r-5"></i>Selesai</span>
                        @elseif($transaction->status == 'pending')
                          <span class="d-flex align-items-center gap-2"><i class="fas fa-circle text-warning f-10 m-r-5"></i>Pending</span>
                        @else
                          <span class="d-flex align-items-center gap-2"><i class="fas fa-circle text-danger f-10 m-r-5"></i>Ditolak</span>
                        @endif
                      </td>
                      <td>{{ $transaction->tanggal ? \Carbon\Carbon::parse($transaction->tanggal)->format('d/m/Y') : $transaction->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="5" class="text-center">Belum ada transaksi</td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12 col-xl-4">
          <h5 class="mb-3">Revenue Analytics</h5>
          <div class="card">
            <div class="list-group list-group-flush">
              <a href="#"
                class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Monthly Growth<span class="h5 mb-0 text-success">+{{ $monthlyRevenue->count() > 1 ? round((($monthlyRevenue->last()['revenue'] ?? 0) - ($monthlyRevenue->skip(max(0, $monthlyRevenue->count() - 2))->first()['revenue'] ?? 0)) / max(1, ($monthlyRevenue->skip(max(0, $monthlyRevenue->count() - 2))->first()['revenue'] ?? 1)) * 100, 2) : 0 }}%</span></a>
              <a href="#"
                class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Weekly Average<span class="h5 mb-0">Rp {{ number_format($weeklyRevenue->avg('revenue'), 0, ',', '.') }}</span></a>
              <a href="#"
                class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Best Month<span class="h5 mb-0">{{ $monthlyRevenue->sortByDesc('revenue')->first()['month'] ?? 'N/A' }}</span></a>
            </div>
            <div class="card-body px-2">
              <div id="analytics-report-chart" data-revenue-analytics='@json($monthlyRevenue)'></div>
            </div>
          </div>
        </div>


        <div class="col-md-12 col-xl-4">
          <h5 class="mb-3">Pesanan Terbaru</h5>
          <div class="card">
            <div class="list-group list-group-flush">
              @forelse($recentOrders as $order)
              <a href="#" class="list-group-item list-group-item-action">
                <div class="d-flex">
                  <div class="flex-shrink-0">
                    <div class="avtar avtar-s rounded-circle text-primary bg-light-primary">
                      <i class="ti ti-shopping-cart f-18"></i>
                    </div>
                  </div>
                  <div class="flex-grow-1 ms-3">
                    <h6 class="mb-1">{{ $order->produk->nama_produk ?? 'N/A' }}</h6>
                    <p class="mb-0 text-muted">{{ $order->user->name ?? 'N/A' }}</p>
                  </div>
                  <div class="flex-shrink-0 text-end">
                    <h6 class="mb-1">{{ $order->jumlah }} pcs</h6>
                    <p class="mb-0 text-muted">{{ $order->created_at->diffForHumans() }}</p>
                  </div>
                </div>
              </a>
              @empty
              <div class="list-group-item text-center">
                <p class="mb-0 text-muted">Belum ada pesanan</p>
              </div>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
