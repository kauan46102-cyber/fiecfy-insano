export function EsqueletoInicio() {
  return (
    <div className="space-y-8 animate-pulse">
      <div className="h-56 rounded-3xl bg-[#161228] border border-violet-500/10 p-8 flex flex-col justify-center gap-4">
        <div className="h-4 w-32 rounded bg-violet-900/50" />
        <div className="h-10 w-56 rounded bg-violet-900/60" />
        <div className="h-10 w-36 rounded-full bg-violet-700/40 mt-2" />
      </div>

      <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
        {[1, 2, 3, 4].map((n) => (
          <div key={n} className="aspect-[4/3.4] rounded-2xl bg-[#161228] border border-violet-500/10" />
        ))}
      </div>
    </div>
  );
}

export function EsqueletoLinha() {
  return (
    <div className="flex items-center justify-between gap-4 px-4 py-3 rounded-xl bg-[#141024]/70 animate-pulse">
      <div className="flex items-center gap-3 flex-1">
        <div className="w-11 h-11 rounded-lg bg-violet-950/70" />
        <div className="space-y-2 flex-1 max-w-xs">
          <div className="h-3.5 w-2/3 rounded bg-violet-900/50" />
          <div className="h-3 w-1/3 rounded bg-violet-950/70" />
        </div>
      </div>
      <div className="h-3 w-12 rounded bg-violet-950/70" />
    </div>
  );
}
