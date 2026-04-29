import { motion } from "motion/react";
import { Link } from "react-router-dom";

export default function Hero() {
  return (
    <section id="home" className="relative min-h-[100svh] flex items-center pt-32 pb-20 overflow-hidden bg-light dark:bg-dark transition-colors duration-500">
      {/* Grid Overlay */}
      <div className="absolute inset-0 z-0 opacity-[0.04] dark:opacity-[0.08] pointer-events-none" 
           style={{ backgroundImage: `linear-gradient(#000 1px, transparent 1px), linear-gradient(90deg, #000 1px, transparent 1px)`, backgroundSize: '60px 60px' }} />
      
      {/* Glow Orbs */}
      <div className="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <motion.div
          animate={{
            scale: [1, 1.15, 1],
            opacity: [0.2, 0.4, 0.2],
            x: [0, 40, 0],
            y: [0, -20, 0],
          }}
          transition={{ duration: 12, repeat: Infinity, ease: "easeInOut" }}
          className="absolute -top-[10%] -right-[10%] w-[70vw] h-[70vw] bg-primary/10 rounded-full blur-[140px]"
        />
        <motion.div
           animate={{
            scale: [1, 1.25, 1],
            opacity: [0.15, 0.35, 0.15],
            x: [0, -30, 0],
            y: [0, 40, 0],
          }}
          transition={{ duration: 18, repeat: Infinity, ease: "easeInOut" }}
          className="absolute -bottom-[20%] -left-[10%] w-[60vw] h-[60vw] bg-secondary/5 rounded-full blur-[120px]"
        />
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div className="grid lg:grid-cols-12 gap-16 items-center">
          <motion.div
            initial={{ opacity: 0, y: 40 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 1.2, ease: [0.16, 1, 0.3, 1] }}
            className="lg:col-span-12 xl:col-span-7"
          >
            <div className="inline-flex items-center gap-4 px-4 py-2 rounded-2xl bg-white/50 dark:bg-white/5 border border-black/5 dark:border-white/10 mb-10 backdrop-blur-lg shadow-sm">
              <span className="w-2 h-2 rounded-full bg-primary animate-pulse shadow-[0_0_10px_rgba(238,108,77,0.5)]" />
              <span className="caption-mono text-primary !mb-0 text-[10px] tracking-[0.3em]">Master Digital Literacies</span>
            </div>
            
            <h1 className="heading-xl mb-12 text-dark dark:text-white transition-colors">
              Empowering<br /> 
              <span className="relative inline-block">
                Creativity.
                <motion.span 
                  initial={{ width: 0 }}
                  whileInView={{ width: '105%' }}
                  viewport={{ once: true }}
                  transition={{ delay: 1, duration: 1.2, ease: [0.16, 1, 0.3, 1] }}
                  className="absolute bottom-6 -left-2 h-5 bg-primary/10 -z-10 rounded-full" 
                />
              </span>
              <br /> 
              <span className="text-primary italic font-serif">Bridging Dreams.</span>
            </h1>
            
            <p className="text-lg md:text-2xl text-dark/60 dark:text-white/50 mb-14 max-w-2xl leading-relaxed font-medium transition-colors tracking-tight text-balance">
              Transforming individual potential through modern digital skills, innovative publishing, and the power of collaborative knowledge sharing.
            </p>

            <div className="flex flex-wrap gap-6 mt-4">
              <Link to="/services" className="pill-button bg-primary text-white text-sm hover:scale-105 active:scale-95 shadow-2xl shadow-primary/30 group !px-10">
                <span className="relative z-10 flex items-center gap-3">
                  Start Your Journey <span className="opacity-60 group-hover:translate-x-2 transition-transform duration-500">→</span>
                </span>
                <div className="absolute inset-0 bg-white/20 -translate-x-full group-hover:translate-x-0 transition-transform duration-700 ease-out" />
              </Link>
              <Link to="/about" className="pill-button bg-transparent border border-dark/10 dark:border-white/10 text-dark dark:text-white text-sm hover:bg-dark dark:hover:bg-white hover:text-white dark:hover:text-dark backdrop-blur-md transition-all duration-500 shadow-xl shadow-black/5 dark:shadow-white/5">
                Our Mission
              </Link>
            </div>
          </motion.div>

          <motion.div
            initial={{ opacity: 0, scale: 0.95 }}
            animate={{ opacity: 1, scale: 1 }}
            transition={{ duration: 1.5, ease: [0.16, 1, 0.3, 1], delay: 0.3 }}
            className="lg:col-span-12 xl:col-span-5 relative"
          >
            <div className="relative group">
              {/* Complex Glow */}
              <div className="absolute -inset-8 bg-primary/20 blur-[100px] opacity-0 group-hover:opacity-40 transition-opacity duration-1000" />
              
              <div className="relative overflow-hidden rounded-[3.5rem] shadow-[0_40px_100px_-20px_rgba(0,0,0,0.4)] border border-black/5 dark:border-white/10 transition-all duration-700 group-hover:shadow-primary/20 group-hover:-translate-y-2">
                <img 
                  src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=1200" 
                  alt="Digital Literacy and Innovation" 
                  className="w-full aspect-[4/5] object-cover transition-transform duration-1000 group-hover:scale-105 will-change-transform"
                  referrerPolicy="no-referrer"
                />
                
                {/* HUD Elements */}
                <div className="absolute inset-0 bg-gradient-to-t from-dark/60 via-transparent to-transparent opacity-40" />
                
                <div className="absolute top-8 left-8 p-6 glass-card rounded-[2.5rem] border-primary/20 max-w-[200px] backdrop-blur-xl">
                  <div className="caption-mono text-primary !mb-3 opacity-90 scale-90 -ml-1">Hub 01 :: Innovation</div>
                  <div className="flex gap-2 mb-4">
                    <motion.div 
                      animate={{ opacity: [1, 0.3, 1] }}
                      transition={{ duration: 2, repeat: Infinity }}
                    className="w-2 h-2 rounded-full bg-primary" />
                    <div className="w-2 h-2 rounded-full bg-primary/20" />
                    <div className="w-2 h-2 rounded-full bg-primary/20" />
                  </div>
                  <p className="text-[11px] font-mono leading-relaxed text-dark/70 dark:text-white/60">
                    Bridging traditional education with digital transformation paradigms.
                  </p>
                </div>

                <div className="absolute bottom-10 left-10 right-10">
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                      <div className="flex -space-x-4">
                        {[1,2,3].map(i => (
                          <div key={i} className="w-11 h-11 rounded-full border-2 border-dark/50 bg-gradient-to-br from-primary to-primary/40 shadow-xl" />
                        ))}
                      </div>
                      <div className="flex flex-col">
                        <span className="text-white text-sm font-black tracking-tight leading-none mb-1">2.5k+ Creators</span>
                        <span className="text-white/40 text-[9px] uppercase font-bold tracking-widest leading-none">Resource Network</span>
                      </div>
                    </div>
                    <div className="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white/50 backdrop-blur-lg">
                       <ArrowRight className="w-4 h-4" />
                    </div>
                  </div>
                </div>
              </div>

              {/* Floating Orbitals */}
              <motion.div
                animate={{ y: [0, -25, 0], rotate: [0, 5, 0] }}
                transition={{ duration: 8, repeat: Infinity, ease: "easeInOut" }}
                className="absolute -right-12 top-1/4 glass-card p-7 rounded-[2rem] border-secondary/20 hidden xl:flex flex-col items-center justify-center shadow-2xl backdrop-blur-3xl"
              >
                <div className="text-primary text-3xl font-black mb-1 italic tracking-tighter">100%</div>
                <div className="caption-mono !mb-0 text-dark/40 dark:text-white/30 text-[8px] tracking-[0.5em]">EMPOWERMENT</div>
              </motion.div>
            </div>
          </motion.div>
        </div>
      </div>

      {/* Vertical Side Indicators */}
      <div className="absolute left-10 top-1/2 -translate-y-1/2 hidden lg:flex flex-col gap-10 opacity-30 group">
        {['VISION', 'LEARN', 'HUB', 'GROW'].map((s, i) => (
           <div key={s} className="flex flex-col items-center gap-4 hover:opacity-100 transition-opacity">
              <span className="font-mono text-[9px] text-dark dark:text-white font-bold vertical-text tracking-[0.6em]">{s}</span>
              <div className={`w-1 h-1 rounded-full bg-primary ${i === 0 ? 'animate-ping' : ''}`} />
           </div>
        ))}
      </div>

      <div className="absolute right-10 bottom-20 hidden lg:flex flex-col items-end gap-1 opacity-20">
        <span className="font-mono text-[9px] text-dark dark:text-white font-black uppercase tracking-[0.4em]">Hub :: Digital Bridge</span>
      </div>
    </section>
  );
}

import { ArrowRight } from "lucide-react";
