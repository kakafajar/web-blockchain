@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-200/80 bg-slate-50 text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring focus:ring-blue-100/80 rounded-xl shadow-sm py-2.5 px-3.5 transition duration-150']) }}>
