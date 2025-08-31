@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full px-3 py-2 bg-gray-900/50 border-gray-600 text-gray-200 placeholder-gray-400 focus:border-red-500 focus:ring-red-500 rounded-md shadow-sm']) !!}>