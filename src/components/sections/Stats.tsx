import { motion, useInView, useSpring, useTransform } from "motion/react";
import { useEffect, useRef } from "react";

function Counter({ value, suffix = "" }: { value: number; suffix?: string }) {
  const ref = useRef(null);
  const inView = useInView(ref, { once: true });
  
  const springValue = useSpring(0, {
    stiffness: 100,
    damping: 30,
    restDelta: 0.001
  });
  
  const displayValue = useTransform(springValue, (current) => 
    Math.floor(current).toLocaleString()
  );

  useEffect(() => {
    if (inView) {
      springValue.set(value);
    }
  }, [inView, value, springValue]);

  return (
    <span ref={ref}>
      <motion.span>{displayValue}</motion.span>
      {suffix}
    </span>
  );
}

import { Book, Landmark, Globe, Zap } from "lucide-react";

// ... previous Counter component remains ...

const stats = [
  { 
    label: "Resources Developed", 
    value: 120, 
    suffix: "+", 
    icon: Book,
    desc: "Pedagogically vetted e-books & print materials." 
  },
  { 
    label: "Institutional Partners", 
    value: 85, 
    suffix: "+", 
    icon: Landmark,
    desc: "Governmental and private school networks." 
  },
  { 
    label: "Regional Market Access", 
    value: 10, 
    suffix: "", 
    icon: Globe,
    desc: "Operational hubs across emerging economies." 
  },
  { 
    label: "Delivery Efficiency", 
    value: 99, 
    suffix: "%", 
    icon: Zap,
    desc: "Uptime on digital infrastructure delivery." 
  },
];

export default function Stats() {
  return (
    <section className="py-24 bg-dark dark:bg-dark/80 text-white relative overflow-hidden font-sans transition-colors duration-300">
      {/* Background decoration */}
      <div className="absolute top-0 right-0 w-1/2 h-full opacity-5 pointer-events-none">
        <svg viewBox="0 0 100 100" className="w-full h-full">
          <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
            <path d="M 10 0 L 0 0 0 10" fill="none" stroke="currentColor" strokeWidth="0.5" />
          </pattern>
          <rect width="100" height="100" fill="url(#grid)" />
        </svg>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-4 text-left">
          {stats.map((stat, i) => (
            <motion.div
              key={i}
              initial={{ opacity: 0, scale: 0.95 }}
              whileInView={{ opacity: 1, scale: 1 }}
              viewport={{ once: true }}
              transition={{ delay: i * 0.1 }}
              className="bg-white/5 backdrop-blur-xl p-8 rounded-[2.5rem] border border-white/10 group hover:bg-white/10 transition-colors"
            >
              <div className="w-10 h-10 rounded-xl bg-primary/20 flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
                <stat.icon className="w-5 h-5" />
              </div>
              <div className="stat-number font-display text-4xl font-bold text-white mb-2">
                <Counter value={stat.value} suffix={stat.suffix} />
              </div>
              <p className="stat-label text-[10px] font-bold text-primary uppercase tracking-[0.2em] mb-3">
                {stat.label}
              </p>
              <p className="text-white/40 text-xs leading-relaxed">
                {stat.desc}
              </p>
            </motion.div>
          ))}
        </div>
        
        <div className="text-center mt-16">
          <p className="text-[10px] font-bold text-gray uppercase tracking-[0.3em]">
            Empowering individuals and institutions within the <span className="text-white">Afrinoverse Ecosystem.</span>
          </p>
        </div>
      </div>
    </section>
  );
}
