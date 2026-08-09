<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Pengeluaran</h2>
            <a href="{{ route('expenses.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">+ Tambah Pengeluaran</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Card Summary / Ringkasan (EXP-07) -->
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-indigo-500">
                <h3 class="text-sm font-bold text-gray-500 uppercase mb-2">Ringkasan Total Pengeluaran</h3>
                <div class="text-3xl font-extrabold text-gray-900 mb-4">
                    Rp {{ number_format($totalAmount, 2, ',', '.') }}
                </div>
                
                <div class="text-xs font-semibold text-gray-600 mb-1">Rincian Per Kategori:</div>
                <div class="flex flex-wrap gap-2">
                    @forelse($categoryBreakdown as $item)
                        <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-medium">
                            {{ $item->category->name ?? 'Uncategorized' }}: Rp {{ number_format($item->total, 2, ',', '.') }}
                        </span>
                    @empty
                        <span class="text-gray-400 text-xs">Belum ada rincian.</span>
                    @endforelse
                </div>
            </div>

            <!-- Form Filter (EXP-04 & EXP-05) -->
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form method="GET" action="{{ route('expenses.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full text-sm border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full text-sm border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kategori</label>
                        <select name="category_id" class="w-full text-sm border-gray-300 rounded-md">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md text-sm w-full">Filter</button>
                        <a href="{{ route('expenses.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Tabel Data Pengeluaran -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            @if(auth()->user()->isAdmin())
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pengguna</th>
                            @endif
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nominal</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($expenses as $expense)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $expense->expense_date->format('d M Y') }}</td>
                                @if(auth()->user()->isAdmin())
                                    <td class="px-4 py-3 text-sm text-indigo-600 font-semibold">{{ $expense->user->name }}</td>
                                @endif
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $expense->category->name }}</td>
                                <td class="px-4 py-3 text-sm font-bold text-gray-900">Rp {{ number_format($expense->amount, 2, ',', '.') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">{{ $expense->description ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-right space-x-2">
                                    @can('update', $expense)
                                        <a href="{{ route('expenses.edit', $expense) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    @endcan
                                    @can('delete', $expense)
                                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="inline" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <!-- Empty State Skenario PDF -->
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                                    Tidak ada catatan pengeluaran yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $expenses->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>