@props(['properties'])

<div class="py-7 grid grid-cols-4 gap-5">
  @foreach ($properties as $property)
    <a href="{{ route('property.detail', ['id' => $property['id']]) }}" class="w-62.5">
        <!-- image -->
        <div>
            <img
                class="aspect-square object-cover rounded-2xl"
                src="/property.jpeg"
                alt="image"
            />
        </div>

        <!-- info -->
        <div class="flex justify-between py-2 text-xs">
            <div>
                <p class="font-semibold mb-1">{{ $property['title'] }}</p>
                <p class="text-gray-500">{{ $property['bedroom'] }} bed{{ $property['bedroom'] > 1 ? 's' : '' }}  &#128900; {{ $property['bathroom'] }} bath{{ $property['bathroom'] > 1 ? 's' : '' }}</p>
            </div>

            <div class="font-bold">${{ $property['price'] }} / night</div>
        </div>
    </a>
  @endforeach
</div>
