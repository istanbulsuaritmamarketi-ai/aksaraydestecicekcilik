@extends('layouts.admin')

@section('title', 'Kategoriler — Deste Çiçekçilik Yönetim')
@section('page_title', 'Kategori Yönetimi')

@section('header_actions')
    <a href="{{ route('admin.categories.create') }}" class="h-9 px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-semibold inline-flex items-center gap-1.5 transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg>
        <span>Yeni Kategori</span>
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-[#e5e9e4] overflow-hidden">
        <div class="p-4 border-b border-[#e5e9e4] flex items-center justify-between">
            <h2 class="text-sm font-bold text-[#18201a]">Tüm Kategoriler ({{ $categories->count() }})</h2>
            <span class="text-xs text-[#59645b]">Sürükle/sırala sırasına göre vitrinde listelenir</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f7f9f6] text-xs font-semibold text-[#59645b] border-b border-[#e5e9e4]">
                    <tr>
                        <th class="py-3 px-4 w-12 text-center">Sıra</th>
                        <th class="py-3 px-4">Kategori Adı</th>
                        <th class="py-3 px-4">URL (Slug)</th>
                        <th class="py-3 px-4 text-center">Ürün Sayısı</th>
                        <th class="py-3 px-4 text-center">Durum</th>
                        <th class="py-3 px-4 text-right">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eef1ed]">
                    @forelse($categories as $category)
                        <tr class="hover:bg-[#fafbfa]">
                            <td class="py-3 px-4 text-center font-mono text-xs text-[#59645b]">{{ $category->sort_order }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-9 h-9 rounded-lg object-contain bg-[#f7f9f6] border border-[#e5e9e4] shrink-0">
                                    <div>
                                        <p class="font-semibold text-[#18201a]">{{ $category->name }}</p>
                                        @if($category->description)
                                            <p class="text-xs text-[#59645b] truncate max-w-xs">{{ $category->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-mono text-xs text-[#59645b]">{{ $category->slug }}</td>
                            <td class="py-3 px-4 text-center font-semibold text-[#18201a]">{{ $category->products_count }}</td>
                            <td class="py-3 px-4 text-center">
                                <form method="POST" action="{{ route('admin.categories.toggle', $category) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-semibold transition cursor-pointer {{ $category->is_active ? 'bg-brand-50 text-brand-600 hover:bg-brand-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                        {{ $category->is_active ? 'Aktif' : 'Pasif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="p-1.5 rounded-md hover:bg-[#f0f2ef] text-[#18201a]" title="Düzenle">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/></svg>
                                    </a>
                                    @if($category->products_count === 0)
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Bu kategoriyi silmek istediğinizden emin misiniz?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-md hover:bg-rose-brand-50 text-rose-brand-600 cursor-pointer" title="Sil">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-[#59645b]">Henüz kategori eklenmemiş.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
