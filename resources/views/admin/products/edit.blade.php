@extends('layouts.admin')
@section('title', 'Edit Product')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex items-center gap-4">
        <a href="/admin/products"
           class="inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-200 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Product</h1>
            <p class="text-sm text-gray-500 mt-1">Update "{{ $product->name }}"</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <form action="/admin/products/{{ $product->id }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Product Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                        placeholder="e.g. Caramel Latte"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent @error('name') border-red-400 @enderror">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Category <span class="text-red-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#C49A2A] bg-white @error('category_id') border-red-400 @enderror">
                        <option value="">Select category...</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Base Price -->
                <div>
                    <label for="base_price" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Base Price (฿) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">฿</span>
                        <input type="number" id="base_price" name="base_price"
                            value="{{ old('base_price', $product->base_price) }}"
                            step="0.01" min="0" required placeholder="0.00"
                            class="w-full pl-8 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent @error('base_price') border-red-400 @enderror">
                    </div>
                    @error('base_price')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">Description</label>
                    <textarea id="description" name="description" rows="3"
                        placeholder="Brief product description..."
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent resize-none @error('description') border-red-400 @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Image -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Product Image</label>
                    @if($product->image)
                        <div class="flex items-center gap-4 mb-3 p-3 bg-gray-50 rounded-xl border border-gray-200">
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-16 h-16 rounded-xl object-cover border border-gray-200">
                            <div>
                                <p class="text-sm font-medium text-gray-700">Current image</p>
                                <p class="text-xs text-gray-400 mt-0.5">Upload a new file below to replace it.</p>
                            </div>
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/*"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#C49A2A] file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#C49A2A] file:text-white hover:file:bg-[#a07d1e] @error('image') border-red-400 @enderror">
                    <p class="mt-1 text-xs text-gray-400">Leave empty to keep current image. Accepted: JPG, PNG, WebP. Max 2MB.</p>
                    @error('image')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sort Order -->
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-gray-700 mb-1.5">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order"
                        value="{{ old('sort_order', $product->sort_order) }}" min="0"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-400">Lower number = shown first.</p>
                </div>

                <!-- Toggles -->
                <div class="flex items-center gap-6 pt-5">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_available" value="1"
                            {{ old('is_available', $product->is_available) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-gray-300 text-[#C49A2A] focus:ring-[#C49A2A]">
                        <span class="text-sm font-medium text-gray-700">Available</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_recommended" value="1"
                            {{ old('is_recommended', $product->is_recommended) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-gray-300 text-[#C49A2A] focus:ring-[#C49A2A]">
                        <span class="text-sm font-medium text-gray-700">Recommended</span>
                    </label>
                </div>

            </div>

            <!-- Submit -->
            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#C49A2A] text-white text-sm font-semibold rounded-xl hover:bg-[#a07d1e] transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Changes
                </button>
                <a href="/admin/products"
                   class="px-6 py-2.5 bg-gray-100 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-200 transition-colors">
                    Cancel
                </a>
            </div>

        </form>
    </div>

    <!-- Customizations Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-semibold text-gray-800">Customizations</h2>
                <p class="text-xs text-gray-400 mt-0.5">Options available for this product (size, sweetness, etc.)</p>
            </div>
        </div>

        @php
            $customizationTypes = ['size', 'sweetness', 'shot', 'syrup', 'milk', 'topping'];
            $grouped = ($product->customizations ?? collect())->groupBy('type');
        @endphp

        @if($product->customizations && $product->customizations->count() > 0)
            <div class="divide-y divide-gray-50">
                @foreach($customizationTypes as $type)
                    @if($grouped->has($type))
                        <div class="px-6 py-4">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">{{ ucfirst($type) }}</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="text-xs text-gray-400 uppercase tracking-wider">
                                            <th class="text-left pb-2 font-semibold">Label</th>
                                            <th class="text-left pb-2 font-semibold">Price Add</th>
                                            <th class="text-left pb-2 font-semibold">Default</th>
                                            <th class="text-left pb-2 font-semibold">Sort</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach($grouped[$type] as $customization)
                                            <tr class="hover:bg-gray-50">
                                                <td class="py-2 font-medium text-gray-800">{{ $customization->label }}</td>
                                                <td class="py-2 text-gray-600">
                                                    @if($customization->price_add > 0)
                                                        <span class="text-green-600 font-medium">+฿{{ number_format($customization->price_add, 2) }}</span>
                                                    @else
                                                        <span class="text-gray-400">—</span>
                                                    @endif
                                                </td>
                                                <td class="py-2">
                                                    @if($customization->is_default)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-[#C49A2A] bg-opacity-10 text-[#C49A2A]">Default</span>
                                                    @else
                                                        <span class="text-gray-300 text-xs">—</span>
                                                    @endif
                                                </td>
                                                <td class="py-2 text-gray-400 text-xs">{{ $customization->sort_order }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="px-6 py-10 text-center text-gray-400">
                <svg class="w-8 h-8 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                <p class="text-sm">No customizations defined for this product.</p>
            </div>
        @endif
    </div>

</div>
@endsection
