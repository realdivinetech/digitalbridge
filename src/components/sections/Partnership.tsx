import { motion } from "motion/react";
import { Handshake } from "lucide-react";

export default function Partnership() {
  return (
    <section className="py-24 bg-white dark:bg-dark transition-colors duration-300">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <motion.div
           initial={{ opacity: 0, scale: 0.95 }}
           whileInView={{ opacity: 1, scale: 1 }}
           viewport={{ once: true }}
           className="relative bg-primary rounded-[3rem] p-12 md:p-20 overflow-hidden"
        >
          {/* Decorative shapes */}
          <div className="absolute top-0 right-0 w-1/3 h-full bg-white/10 -skew-x-12 translate-x-1/2" />
          <div className="absolute -bottom-20 -left-20 w-64 h-64 bg-dark/10 rounded-full blur-3xl" />

          <div className="relative z-10 grid lg:grid-cols-2 gap-12 items-center">
            <div>
              <div className="w-16 h-16 bg-white/20 backdrop-blur-xl rounded-2xl flex items-center justify-center mb-8">
                <Handshake className="text-white w-8 h-8" />
              </div>
              <h2 className="font-display text-4xl md:text-5xl font-bold text-white mb-6">
                Connected for <br />Empowerment
              </h2>
              <p className="text-white/80 text-lg mb-8 leading-relaxed max-w-md">
                Digital Bridge doesn't work in isolation. We are a specialized hub within the Afrinoverse ecosystem, focused on bridging the skills gap through tech-driven education.
              </p>
              <div className="flex flex-wrap gap-8 pt-4 opacity-80 hover:opacity-100 transition-all duration-700 text-white mb-10">
                {["EduBoard", "LogisticsSync", "AfrinoPay", "EduTech Africa"].map(p => (
                  <div key={p} className="text-sm font-display font-black tracking-widest italic">{p}</div>
                ))}
              </div>
              <div className="flex flex-wrap gap-4">
                <button className="pill-button bg-white text-dark text-sm hover:bg-dark hover:text-white transition-colors">
                  Join the Network
                </button>
              </div>
            </div>

            <div className="lg:block">
              <div className="grid grid-cols-2 gap-4 mt-12 lg:mt-0">
                <div className="aspect-square bg-white/10 backdrop-blur-sm rounded-3xl border border-white/20 flex flex-col items-center justify-center p-6 text-center group hover:bg-white/20 transition-colors">
                  <div className="font-display font-bold text-3xl mb-1 text-white">1,200+</div>
                  <div className="text-[10px] font-bold uppercase tracking-widest text-white/50">Schools Impacted</div>
                </div>
                <div className="aspect-square rounded-3xl overflow-hidden relative group">
                  <img 
                    src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=400" 
                    alt="Students Learning" 
                    className="w-full h-full object-cover group-hover:scale-110 transition-all duration-700" 
                  />
                  <div className="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent">
                     <span className="text-[8px] font-mono text-white tracking-widest">ECOSYSTEM :: LIVE</span>
                  </div>
                </div>
                <div className="aspect-square rounded-3xl overflow-hidden relative group">
                  <img 
                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=400" 
                    alt="Digital Innovation" 
                    className="w-full h-full object-cover group-hover:scale-110 transition-all duration-700" 
                  />
                  <div className="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/60 to-transparent">
                     <span className="text-[8px] font-mono text-white tracking-widest">ASSETS :: SYNC</span>
                  </div>
                </div>
                <div className="aspect-square bg-white/10 backdrop-blur-sm rounded-3xl border border-white/20 flex flex-col items-center justify-center p-6 text-center group hover:bg-white/20 transition-colors">
                  <div className="font-display font-bold text-3xl mb-1 text-white">400+</div>
                  <div className="text-[10px] font-bold uppercase tracking-widest text-white/50">Eco-Resources</div>
                </div>
              </div>
            </div>
          </div>
        </motion.div>
      </div>
    </section>
  );
}
