@extends('layouts.main') 

@section('title')
    {{ $property->title }}
@endsection

@section('content')
<div class="pb-25">
    <h3 class="font-bold text-3xl">{{ $property->title }}</h3>

    <div class="flex gap-3 text-xs text-gray-600 py-2">
        <p>📌 {{ $property->location }}</p>
        <p>⭐ New Listing</p>
        <p>👤 Hosted by Test User</p>
    </div>

    <!-- gallery -->
    <div class="flex gap-3 py-6">
        <div class="flex-1">
            <img
                class="rounded-l-2xl"
                src="https://placehold.co/600x450/EEE/31343C?text=Main+Photo"
                alt="main"
            />
        </div>

        <div class="flex-1 grid grid-cols-2 gap-3">
            <img
                src="https://placehold.co/300x225/EEE/31343C?text=Bedroom+Photo"
                alt="bedroom"
            />
            <img
                class="rounded-tr-2xl"
                src="https://placehold.co/300x225/EEE/31343C?text=Kitchen+Photo"
                alt="kitchen"
            />
            <img
                src="https://placehold.co/300x225/EEE/31343C?text=Bathroom+Photo"
                alt="bathroom"
            />
            <img
                class="rounded-br-2xl"
                src="https://placehold.co/300x225/EEE/31343C?text=View"
                alt="view"
            />
        </div>
    </div>

    <div class="flex gap-5">
        <!-- details -->
        <div class="flex-2 px-5">
            <h5 class="font-semibold text-xl py-3">About this space</h5>
            <!-- bedroom - bathroom -->
            <div class="flex gap-3 text-gray-600">
                <p>
                    🛏️
                    {{ $property->bedroom }}
                    Bedroom{{ $property->bedroom > 1 ? 's' : '' }}
                </p>
                <p>
                    🛁
                    {{ $property->bathroom }}
                    Bathroom{{ $property->bathroom > 1 ? 's' : '' }}
                </p>
            </div>
            <!-- description -->
            <div class="py-5 text-gray-600">
                {{ $property->description }}
            </div>
        </div>

        <!-- reserve now -->
        <div class="flex-1">
            <div class="bg-white p-5 rounded-2xl shadow-2xl">
                <!-- price -->
                <p class="font-bold mb-5 text-2xl">
                    ${{ $property->price }}
                    <span class="font-normal text-xs text-gray-600"
                        >/ night</span
                    >
                </p>
                <div class="flex font-bold mb-5">
                    <div
                        class="flex-1 border border-gray-400 rounded-l-xl p-3 text-[10px]"
                    >
                        <p>CHECK-IN</p>
                        <div class="flex justify-between font-semibold">
                            <p>mm/dd/yyyy</p>
                            <iconify-icon icon="uil:calender"></iconify-icon>
                        </div>
                    </div>
                    <div
                        class="flex-1 border border-gray-400 rounded-r-xl p-3 text-[10px]"
                    >
                        <p>CHECK-OUT</p>
                        <div class="flex justify-between font-semibold">
                            <p>mm/dd/yyyy</p>
                            <iconify-icon icon="uil:calender"></iconify-icon>
                        </div>
                    </div>
                </div>
                <div>
                    <button
                        class="text-white bg-red-500 rounded-xl w-full py-3 font-bold cursor-pointer"
                    >
                        Reserve Now
                    </button>
                </div>
                <p class="text-[12px] text-gray-600 text-center mt-3">
                    You won't be charged yet
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
