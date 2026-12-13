<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Insurance Products
        </h2>
    </x-slot>

                    <div class="py-12">
                        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

                            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                                <div class="p-6">

                                    <div class="mb-6 flex items-center justify-between">

                    <h2 class="text-xl font-semibold">
                        Insurance Product List
                    </h2>

                    <a
                        href="{{ route('insurance-products.create') }}"
                        class="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700"
                    >
                        + Add Product
                    </a>

                </div>
                     @if (session('success'))
                        <div class="mb-6 rounded-md border border-green-200 bg-green-50 p-4 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">

                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-4">No</th>
                                    <th class="p-4">Code</th>
                                    <th class="p-4">Name</th>
                                    <th class="p-4">Category</th>
                                    <th class="p-4">Premium</th>
                                    <th class="p-4">Coverage</th>
                                    <th class="p-4">Status</th>
                                    <th class="p-4">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($products as $product)
                                    <tr class="border-b">
                                        <td class="p-4">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="p-4">
                                            {{ $product->code }}
                                        </td>

                                        <td class="p-4">
                                            {{ $product->name }}
                                        </td>

                                        <td class="p-4">
                                            {{ $product->category }}
                                        </td>

                                        <td class="p-4">
                                            Rp {{ number_format($product->premium, 0, ',', '.') }}
                                        </td>

                                        <td class="p-4">
                                            Rp {{ number_format($product->coverage_amount, 0, ',', '.') }}
                                        </td>

                                        <td class="p-4">
                                            @if ($product->is_active)
                                                <span class="rounded-full bg-green-100 px-3 py-1 text-green-700">
                                                    Active
                                                </span>
                                            @else
                                                <span class="rounded-full bg-red-100 px-3 py-1 text-red-700">
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>
                                       <td class="p-4">
                                                <div class="flex items-center gap-2">

                                                    {{-- Edit Button --}}
                                                    <a
                                                        href="{{ route('insurance-products.edit', $product->id) }}"
                                                        class="rounded-md bg-blue-50 px-3 py-2 text-sm font-medium text-blue-600 hover:bg-blue-100"
                                                    >
                                                        Edit
                                                    </a>

                                                    {{-- Open Delete Modal --}}
                                                    <button
                                                        type="button"
                                                        x-data
                                                        x-on:click="$dispatch('open-modal', 'delete-product-{{ $product->id }}')"
                                                        class="rounded-md bg-red-50 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-100"
                                                    >
                                                        Delete
                                                    </button>

                                                    {{-- Delete Confirmation Modal --}}
                                                    <x-modal
                                                        name="delete-product-{{ $product->id }}"
                                                        :show="false"
                                                        maxWidth="md"
                                                    >
                                                        <form
                                                            action="{{ route('insurance-products.destroy', $product->id) }}"
                                                            method="POST"
                                                            class="p-6"
                                                        >
                                                            @csrf
                                                            @method('DELETE')

                                                            <h2 class="text-lg font-medium text-gray-900">
                                                                Delete Insurance Product
                                                            </h2>

                                                            <p class="mt-3 text-sm text-gray-600">
                                                                Are you sure you want to delete
                                                                <strong>{{ $product->name }}</strong>?
                                                            </p>

                                                            <p class="mt-2 text-sm text-red-600">
                                                                This action cannot be undone.
                                                            </p>

                                                            <div class="mt-6 flex justify-end gap-3">

                                                                <x-secondary-button
                                                                    type="button"
                                                                    x-on:click="$dispatch('close')"
                                                                >
                                                                    Cancel
                                                                </x-secondary-button>

                                                                <x-danger-button type="submit">
                                                                    Delete Product
                                                                </x-danger-button>

                                                            </div>
                                                        </form>
                                                    </x-modal>

                                                </div>
                                            </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="p-6 text-center text-gray-500">
                                            No insurance products found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>