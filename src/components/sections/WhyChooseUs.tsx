import { motion } from "motion/react";
import { ShieldCheck, Zap, Layers, Globe2, BarChart3, Users2 } from "lucide-react";

const reasons = [
  { icon: ShieldCheck, title: "Academic Rigor", desc: "Expert selection and peer-review processes." },
  { icon: Layers, title: "High-Quality Editorial", desc: "Meticulous standards for every publication." },
  { icon: Zap, title: "Modern Workflows", desc: "Efficiency powered by 2026 publishing tech." },
  { icon: Globe2, title: "Print + Digital", desc: "Seamless integration across all platforms." },
  { icon: BarChart3, title: "Scalable Solutions", desc: "Impactful results for any institution size." },
  { icon: Users2, title: "Ecosystem Support", desc: "Deep integration with the Afrinoverse network." },
];

export default function WhyChooseUs() {
  return (
    <section className="py-32 bg-dark dark:bg-dark/80 text-white relative overflow-hidden transition-colors duration-500">
      {/* Background Tech Decor */}
      <div className="absolute top-0 right-0 w-1/2 h-full opacity-10 pointer-events-none">
        <svg viewBox="0 0 400 400" className="w-full h-full fill-none stroke-primary/30 stroke-1 scale-150 origin-top-right">
          <circle cx="200" cy="200" r="150" strokeDasharray="10 10" />
          <circle cx="200" cy="200" r="100" strokeDasharray="5 5" />
          <path d="M200 50v300M50 200h300" strokeDasharray="2 2" />
        </svg>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="grid lg:grid-cols-12 gap-16 items-center">
          <div className="lg:col-span-5">
            <span className="caption-mono text-primary">System Integrity</span>
            <h2 className="heading-lg mb-8 !leading-tight">
              Why Partner <br /><span className="text-primary italic">With Us?</span>
            </h2>
            <p className="text-xl text-white/60 mb-10 leading-relaxed font-medium tracking-tight">
              Afrinoverse combines deep pedagogical domain expertise with high-fidelity infrastructure to deliver resources built for 2026 and beyond.
            </p>
            
            <div className="flex items-center gap-4 text-xs font-mono text-primary/70">
              <span className="w-12 h-px bg-primary/40" />
              <span>CORE PROTOCOLS ENGAGED</span>
            </div>
          </div>

          <div className="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-6 gap-6 auto-rows-[160px]">
            {reasons.map((item, i) => (
              <motion.div
                key={i}
                initial={{ opacity: 0, scale: 0.9 }}
                whileInView={{ opacity: 1, scale: 1 }}
                viewport={{ once: true }}
                transition={{ delay: i * 0.05 }}
                className={`${i === 0 || i === 3 ? 'md:col-span-3' : 'md:col-span-3'} bg-white/5 border border-white/5 rounded-3xl p-6 glass-card glow-hover group cursor-crosshair`}
              >
                <div className="flex gap-5 h-full">
                  <div className="shrink-0 w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                    <item.icon className="w-6 h-6" />
                  </div>
                  <div className="flex flex-col justify-center">
                    <h4 className="text-lg font-display font-bold mb-1 tracking-tight group-hover:text-primary transition-colors">{item.title}</h4>
                    <p className="text-[13px] text-white/40 leading-snug group-hover:text-white/60 transition-colors">{item.desc}</p>
                  </div>
                </div>
              </motion.div>
            ))}
            
            {/* Visual Balance Card */}
            <motion.div
              initial={{ opacity: 0, scale: 0.9 }}
              whileInView={{ opacity: 1, scale: 1 }}
              viewport={{ once: true }}
              className="md:col-span-6 md:row-span-1 rounded-3xl overflow-hidden relative group"
            >
              <img 
                src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&q=80&w=1200" 
                alt="Technology and Collaboration" 
                className="w-full h-full object-cover transition-all duration-1000 group-hover:scale-110"
              />
              <div className="absolute inset-0 bg-primary/5 group-hover:bg-transparent transition-all" />
              <div className="absolute inset-x-0 bottom-0 p-6 bg-gradient-to-t from-dark/80 to-transparent">
                 <p className="text-[10px] font-mono text-white/80 tracking-widest uppercase">Systemic Integration :: Real-time Assets</p>
              </div>
            </motion.div>
          </div>
        </div>
      </div>

      {/* Scanning Line */}
      <motion.div 
        animate={{ translateY: ['-100%', '300%'] }}
        transition={{ duration: 10, repeat: Infinity, ease: 'linear' }}
        className="absolute inset-x-0 h-px bg-primary/20 z-0 pointer-events-none"
      />
    </section>
  );
}
