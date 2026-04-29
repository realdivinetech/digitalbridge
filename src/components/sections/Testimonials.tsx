import { motion, AnimatePresence } from "motion/react";
import { Quote } from "lucide-react";
import { useState, useEffect } from "react";

const testimonials = [
  {
    quote: "DigitalBridge transformed our school's curriculum delivery. Their digital platforms are intuitive and highly impactful for our students.",
    author: "Dr. Sarah Adeyemi",
    role: "Principal, Premiere Academy",
    image: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=200"
  },
  {
    quote: "The editorial quality of their physical books is world-class. It's refreshing to see such high standards in educational publishing.",
    author: "James Okoro",
    role: "Educational Consultant",
    image: "https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200"
  },
  {
    quote: "Scaling our learning resources across multiple regions was only possible through DigitalBridge's innovative distribution network.",
    author: "Funmi Williams",
    role: "Director of Studies, Global Schools Network",
    image: "https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=200"
  }
];

export default function Testimonials() {
  const [activeIndex, setActiveIndex] = useState(0);

  useEffect(() => {
    const timer = setInterval(() => {
      setActiveIndex((prev) => (prev + 1) % testimonials.length);
    }, 8000);
    return () => clearInterval(timer);
  }, []);

  return (
    <section className="py-32 bg-white dark:bg-dark overflow-hidden font-sans border-y border-black/5 dark:border-white/10 transition-colors duration-500 relative">
      {/* Background Decor */}
      <div className="absolute top-1/2 left-0 -translate-y-1/2 w-64 h-64 bg-primary/5 rounded-full blur-3xl" />
      <div className="absolute bottom-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl" />

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="flex flex-col lg:flex-row items-center gap-20">
          <div className="w-full lg:w-1/3 text-center lg:text-left">
            <span className="caption-mono text-primary">Institutional Trust</span>
            <h2 className="heading-lg !text-5xl md:!text-6xl mb-8">
              Voices of <br /><span className="text-primary italic">Innovation.</span>
            </h2>
            <p className="text-gray dark:text-white/40 font-medium mb-10">
              Trusted by leading secondary and tertiary institutions to architect the digital future of literacy.
            </p>
            <div className="flex justify-center lg:justify-start gap-4">
              {testimonials.map((_, i) => (
                <button
                  key={i}
                  onClick={() => setActiveIndex(i)}
                  className={`h-1 transition-all duration-700 rounded-full ${
                    activeIndex === i ? 'w-12 bg-primary' : 'w-4 bg-dark/10 dark:bg-white/10 hover:bg-primary/40'
                  }`}
                  aria-label={`Go to testimonial ${i + 1}`}
                />
              ))}
            </div>
          </div>

          <div className="w-full lg:w-2/3 relative min-h-[400px] flex items-center">
            <AnimatePresence mode="wait">
              {testimonials.map((t, i) => i === activeIndex && (
                <motion.div
                  key={i}
                  initial={{ opacity: 0, x: 40 }}
                  animate={{ opacity: 1, x: 0 }}
                  exit={{ opacity: 0, x: -40 }}
                  transition={{ duration: 0.8, ease: [0.16, 1, 0.3, 1] }}
                  className="w-full"
                >
                  <div className="glass-card !bg-light/40 dark:!bg-white/[0.03] p-10 md:p-16 rounded-[3rem] border-black/5 dark:border-white/5 relative">
                    <Quote className="absolute top-10 right-14 w-20 h-20 text-primary opacity-[0.07] dark:opacity-[0.15] pointer-events-none" />
                    
                    <p className="text-2xl md:text-3xl font-medium text-dark dark:text-white leading-[1.3] mb-12 tracking-tight transition-colors relative z-10">
                      "{t.quote}"
                    </p>
                    
                    <div className="flex items-center gap-6">
                      <div className="w-16 h-16 rounded-2xl overflow-hidden shadow-premium border-2 border-white dark:border-white/10">
                         <img src={t.image} alt={t.author} className="w-full h-full object-cover" />
                      </div>
                      <div>
                        <div className="font-display font-bold text-xl text-dark dark:text-white transition-colors">{t.author}</div>
                        <div className="text-[10px] font-bold text-primary uppercase tracking-[0.2em]">{t.role}</div>
                      </div>
                    </div>
                  </div>
                </motion.div>
              ))}
            </AnimatePresence>
          </div>
        </div>
      </div>
    </section>
  );
}
