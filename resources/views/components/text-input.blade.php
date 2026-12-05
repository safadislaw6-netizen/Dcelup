@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-800 bg-slate-950 text-white placeholder-slate-500 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 rounded-xl shadow-sm']) }}>
