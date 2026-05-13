<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- gambar--}}
            <div x-data="{
                activeImage: '{{ $product->images->count()
                    ? asset('storage/' . (
                    $product->images->where('is_primary', true)->first()->image_url
                    ?? $product->images->first()->image_url
             ))
        : ''
    }}'
}" class="space-y-4">

                <div class="overflow-hidden rounded-xl border bg-white shadow
                        dark:bg-gray-800 dark:border-gray-600">
                    <img :src="activeImage" class="w-full h-80 object-cover">
                </div>

                <div class="flex gap-2 flex-wrap">
                    @foreach ($product->images as $index => $img)
                    @php $url = asset('storage/' . $img->image_url); @endphp
                    <button @click="activeImage = '{{ $url }}'" class="px-3 py-1 border rounded text-sm transition-all
            bg-white text-gray-700 border-gray-300
            dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600
            hover:border-blue-500" :class="activeImage === '{{ $url }}'
                ? '!bg-blue-600 !text-white !border-blue-600 shadow-md'
                : ''">
                        {{ $index + 1 }}
                    </button>
                    @endforeach
                </div>
            </div>

            {{--info produk--}}
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-600 shadow rounded-lg p-6">
                <div class="flex items-start gap-4">
                    @if(isset($product) && $product->brand && $product->brand->logo)
                    <div
                        class="w-16 h-16 shrink-0 rounded-full overflow-hidden border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-sm">
                        <img src="{{ asset('logo/' . $product->brand->logo) }}" alt="{{ $product->brand->name }}"
                            class="w-full h-full object-cover">
                    </div>
                    @endif
                    <div class="space-y-2">

                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $product->name }}
                        </h1>
                        <p class="text-blue-600 font-semibold">
                            Rp {{ number_format($product->base_price, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            {{ $product->description }}
                        </p>
                    </div>
                </div>
            </div>

            {{--kategori--}}
            <div
                class="bg-white dark:bg-gray-800 dark:border dark:border-gray-600 shadow rounded-lg p-6 grid md:grid-cols-2 gap-4">
                <div>
                    <h3 class="font-semibold mb-2 text-gray-900 dark:text-gray-100">Brand</h3>
                    <p class="text-gray-700 dark:text-gray-300">{{ $product->brand->name ?? '-' }}</p>
                </div>
                <div>
                    <h3 class="font-semibold mb-2 text-gray-900 dark:text-gray-100">Category</h3>
                    <p class="text-gray-700 dark:text-gray-300">{{ $product->category->name ?? '-' }}</p>
                </div>
            </div>

            {{-- ukuran --}}
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-600 shadow rounded-lg p-6">
                <h3 class="font-semibold mb-4 text-gray-900 dark:text-gray-100">
                    Tags
                </h3>

                <div class="flex flex-wrap gap-2">
                    @forelse ($product->sizes ?? [] as $size)
                    <span class="px-3 py-1 border rounded text-sm
                bg-gray-100 text-gray-800
                dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600">
                        {{ $size->size_name }}
                    </span>
                    @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        No sizes added
                    </p>
                    @endforelse
                </div>
            </div>

            {{-- variant --}}
            <div class="bg-white dark:bg-gray-800 dark:border dark:border-gray-600 shadow rounded-lg p-6">
                <h3 class="font-semibold mb-4 text-gray-900 dark:text-gray-100">
                    Variants Colors
                </h3>

                <div class="grid md:grid-cols-3 gap-3">
                    @forelse ($product->variants as $variant)
                    <div class="border rounded-lg p-3 flex items-center gap-3
                dark:border-gray-600">

                        <div class="w-4 h-4 rounded-full border"
                            style="background-color: <?php echo $variant->color_code ?? '#000000'; ?>;">
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                {{ $variant->color_name }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-300">
                                {{ $variant->color_code }}
                            </p>
                        </div>
                    </div>

                    @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        No variants
                    </p>
                    @endforelse
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('product-variant.create', ['product_id' => $product->id]) }}"
                    class="group inline-flex items-center bg-blue-200 hover:bg-blue-700 text-blue-600 hover:text-white rounded-full transition-all duration-300 hover:shadow-md active:scale-95">
                    <div
                        class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 group-hover:bg-blue-200 group-hover:text-blue-700 transition-all duration-300">
                    </div>
                    <div class="pl-2 pr-6 py-2 text-xs font-medium">
                        Add Color
                    </div>
                </a>

                <a href="{{ route('product-size.create', ['product_id' => $product->id]) }}"
                    class="group inline-flex items-center bg-yellow-200 hover:bg-yellow-800 text-yellow-700 hover:text-white rounded-full transition-all duration-300 hover:shadow-md active:scale-95">
                    <div
                        class="w-8 h-8 flex items-center justify-center rounded-full bg-yellow-100 text-yellow-700 group-hover:bg-yellow-700 group-hover:text-white transition-all duration-300">
                    </div>
                    <div class="pl-2 pr-6 py-2 text-xs font-medium">
                        Add Tags
                    </div>
                </a>

                <a href="{{ route('product-images.create', ['product_id' => $product->id]) }}"
                    class="group inline-flex items-center bg-gray-200 hover:bg-gray-800 text-gray-700 hover:text-white rounded-full transition-all duration-300 hover:shadow-md active:scale-95">
                    <div
                        class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 text-gray-700 group-hover:bg-gray-700 group-hover:text-white transition-all duration-300">
                    </div>
                    <div class="pl-2 pr-6 py-2 text-xs font-medium">
                        Add Image
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>