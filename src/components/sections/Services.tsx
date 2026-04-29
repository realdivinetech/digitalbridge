import { motion } from "motion/react";
import { Book, GraduationCap, Laptop, Users, PencilLine, Handshake } from "lucide-react";

const services = [
  {
    title: "Digital Publishing",
    description: "End-to-end digital conversion and interactive resource development for institutions.",
    icon: Laptop,
    image: "https://images.unsplash.com/photo-1491843384429-1834e72599b7?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "Curriculum Design",
    description: "Modern, research-backed educational content tailored for the secondary market.",
    icon: GraduationCap,
    image: "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "Global Distribution",
    description: "Strategic logistics network reaching thousands of educational centers monthly.",
    icon: Book,
    image: "https://images.unsplash.com/photo-1566121316354-91b3563a2fa8?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "Elite Consultancy",
    description: "Custom solutions for schools to optimize learning outcomes and teacher efficiency.",
    icon: Users,
    image: "https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "Adaptive Platforms",
    description: "AI-enhanced learning environments that adjust to individual student needs.",
    icon: Handshake,
    image: "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "Expert Editorial",
    description: "World-class editing and content refinement for educational publications.",
    icon: PencilLine,
    image: "https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&q=80&w=600"
  },
];

export default function Services() {
  return (
    <section id="services" className="py-32 bg-light dark:bg-dark transition-colors duration-300 font-sans overflow-hidden">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col md:flex-row items-end justify-between mb-24 gap-8">
          <div className="max-w-2xl">
            <motion.p
              initial={{ opacity: 0, x: -20 }}
              whileInView={{ opacity: 1, x: 0 }}
              viewport={{ once: true }}
              className="caption-mono text-primary"
            >
              Strategic Core
            </motion.p>
            <motion.h2
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: 0.1, duration: 0.8 }}
              className="heading-lg"
            >
              Empowering Minds <span className="text-primary italic">Through Systemic Innovation.</span>
            </motion.h2>
          </div>
          <motion.p 
            initial={{ opacity: 0 }}
            whileInView={{ opacity: 1 }}
            viewport={{ once: true }}
            transition={{ delay: 0.4 }}
            className="text-gray dark:text-white/40 text-[11px] font-mono uppercase tracking-[0.3em] max-w-[200px] leading-relaxed hidden lg:block"
          >
            DigitalBridge infrastructure enables high-fidelity educational media distribution at scale.
          </motion.p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-12 gap-6 auto-rows-[280px]">
          {services.map((service, i) => {
            const spans = [
              "md:col-span-8 md:row-span-2", 
              "md:col-span-4 md:row-span-1",
              "md:col-span-4 md:row-span-1",
              "md:col-span-4 md:row-span-2",
              "md:col-span-8 md:row-span-1",
              "md:col-span-4 md:row-span-1",
            ];
            
            return (
              <motion.div
                key={i}
                initial={{ opacity: 0, y: 40 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: i * 0.1, duration: 1, ease: [0.16, 1, 0.3, 1] }}
                className={`bento-item group p-0 ${spans[i] || "md:col-span-4"}`}
              >
                {/* Image Background for some items */}
                {(i === 0 || i === 3 || i === 4) && (
                  <div className="absolute inset-0 z-0">
                    <img src={service.image} alt="" className="w-full h-full object-cover opacity-10 dark:opacity-20 group-hover:scale-110 group-hover:opacity-20 dark:group-hover:opacity-40 transition-all duration-1000 grayscale" />
                    <div className="absolute inset-0 bg-gradient-to-br from-light via-light/80 to-transparent dark:from-dark dark:via-dark/80 dark:to-transparent" />
                  </div>
                )}

                <div className="relative z-10 h-full p-10 flex flex-col justify-between">
                  <div>
                    <div className="w-14 h-14 rounded-2xl bg-white dark:bg-white/10 flex items-center justify-center text-primary mb-8 shadow-sm transition-all duration-500 group-hover:bg-primary group-hover:text-white group-hover:scale-110 group-hover:rotate-6">
                      <service.icon className="w-7 h-7" />
                    </div>
                    <h3 className="text-3xl font-display font-bold text-dark dark:text-white mb-5 tracking-tighter leading-none group-hover:text-primary transition-colors">
                      {service.title}
                    </h3>
                    <p className="text-gray dark:text-white/50 text-base leading-snug font-medium max-w-[320px]">
                      {service.description}
                    </p>
                  </div>
                  
                  <div className="flex items-center justify-between mt-6">
                    <span className="text-[10px] font-mono font-bold uppercase tracking-[0.3em] text-primary opacity-40 group-hover:opacity-100 transition-opacity">
                      Module :: 0{i+1}
                    </span>
                    <div className="w-8 h-[1px] bg-primary/20 group-hover:w-16 transition-all duration-500" />
                  </div>
                </div>
              </motion.div>
            );
          })}
        </div>
      </div>
    </section>
  );
}
