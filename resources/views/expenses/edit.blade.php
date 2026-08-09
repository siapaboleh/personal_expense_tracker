<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Edit Pengeluaran</h2></x-slot>

    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <form action="{{ route('expenses.update', $expense) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                    <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" class="w-full border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <select name="category_id" class="w-full border-gray-300 rounded-md" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $expense->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nominal (Rp)</label>
                    <input type="number" step="0.01" name="amount" value="{{ old('amount', $expense->amount) }}" class="w-full border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Deskripsi/Keterangan</label>
                    <textarea name="description" class="w-full border-gray-300 rounded-md" rows="3">{{ old('description', $expense->description) }}</textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('expenses.index') }}" class="px-4 py-2 border rounded-md text-gray-600">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>