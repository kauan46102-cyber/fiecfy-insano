export default function FundoEntrada() {
  return (
    <>
      <div
        className="absolute inset-0 pointer-events-none"
        style={{
          background:
            'radial-gradient(circle at 50% 18%, rgba(124, 58, 237, 0.34), transparent 55%), radial-gradient(circle at 82% 72%, rgba(168, 85, 247, 0.24), transparent 45%), linear-gradient(180deg, #120926 0%, #090612 65%, #06040c 100%)',
        }}
      />

      <svg
        viewBox="0 0 1440 800"
        className="absolute inset-0 w-full h-full pointer-events-none"
        preserveAspectRatio="xMidYMax slice"
      >
        <g fill="#e9d5ff" opacity="0.55">
          <circle cx="140" cy="110" r="1.5" />
          <circle cx="290" cy="180" r="1.2" />
          <circle cx="420" cy="95" r="1.8" />
          <circle cx="610" cy="145" r="1.1" />
          <circle cx="880" cy="90" r="1.6" />
          <circle cx="1050" cy="165" r="1.3" />
          <circle cx="1220" cy="115" r="1.7" />
          <circle cx="1340" cy="210" r="1.2" />
        </g>

        <ellipse cx="1140" cy="640" rx="380" ry="120" fill="#7c3aed" opacity="0.16" />
        <path d="M0 800 L0 650 Q220 590 460 660 T940 640 T1440 615 L1440 800 Z" fill="#06030d" />
        <path d="M0 800 L0 705 Q150 675 310 710 T650 700 T1060 695 T1440 675 L1440 800 Z" fill="#040208" />
      </svg>
    </>
  );
}
