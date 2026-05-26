@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-800 bg-slate-950 text-slate-100 placeholder-slate-600 focus:border-cyan-500 focus:ring focus:ring-cyan-950/50 rounded-xl shadow-sm']) }}>
