import { motion } from "motion/react";
import { CheckCircle2 } from "lucide-react";

const highlights = [
  "Educational publishing excellence",
  "Print and digital solutions",
  "Innovation-driven learning resources",
  "Institutional partnerships",
];

export default function About() {
  return (
    <section id="about" className="py-24 bg-white dark:bg-dark/50 overflow-hidden transition-colors duration-300">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid lg:grid-cols-2 gap-20 items-center">
          <motion.div
            initial={{ opacity: 0, scale: 0.95 }}
            whileInView={{ opacity: 1, scale: 1 }}
            viewport={{ once: true }}
            className="relative"
          >
            <div className="aspect-square bg-light dark:bg-white/5 rounded-[3rem] overflow-hidden relative shadow-2xl">
               <img 
                 src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&q=80&w=1000" 
                 alt="Modern Education" 
                 className="w-full h-full object-cover"
                 referrerPolicy="no-referrer"
               />
               <div className="absolute inset-0 bg-primary/10 mix-blend-multiply" />
            </div>
            
            {/* Overlay card */}
            <motion.div
              initial={{ y: 20, opacity: 0 }}
              whileInView={{ y: 0, opacity: 1 }}
              viewport={{ once: true }}
              transition={{ delay: 0.3 }}
              className="absolute -bottom-8 -right-8 bg-white/80 dark:bg-dark/80 backdrop-blur-md p-10 rounded-[2rem] shadow-2xl max-w-sm border border-white/20"
            >
              <p className="text-dark dark:text-white font-medium leading-relaxed transition-colors">
                "We don't just publish books; we bridge the gap between static content and dynamic learning futures."
              </p>
              <div className="mt-6 flex items-center gap-3">
                <div className="w-12 h-12 rounded-full bg-primary" />
                <div>
                  <div className="font-bold text-dark dark:text-white transition-colors">Digital Bridge Team</div>
                  <div className="text-sm text-dark/50 dark:text-white/50 transition-colors">Innovation Hub</div>
                </div>
              </div>
            </motion.div>
          </motion.div>

          <motion.div
            initial={{ opacity: 0, y: 30 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
          >
            <h2 className="font-display text-5xl md:text-6xl font-bold mb-8 text-dark dark:text-white leading-[1.05] tracking-tight transition-colors">
              Empowering the <br />Next Generation of <br /><span className="text-primary italic">Learners.</span>
            </h2>
            
            <p className="text-lg text-dark/70 dark:text-white/70 mb-10 leading-relaxed font-medium transition-colors">
              Digital Bridge is a specialized innovation hub within the Afrinoverse Ecosystem. We are focused on delivering impactful educational media, master digital literacies, and scalable knowledge-sharing solutions for the modern age.
            </p>

            <div className="grid sm:grid-cols-2 gap-8 mb-12">
              {highlights.map((item, i) => (
                <motion.div
                  key={i}
                  initial={{ opacity: 0, x: -10 }}
                  whileInView={{ opacity: 1, x: 0 }}
                  viewport={{ once: true }}
                  transition={{ delay: i * 0.1 }}
                  className="flex items-center gap-3"
                >
                  <div className="w-2 h-2 rounded-full bg-primary" />
                  <span className="font-bold text-[15px] text-dark dark:text-white tracking-tight transition-colors">{item}</span>
                </motion.div>
              ))}
            </div>

            <button className="pill-button bg-dark text-white dark:bg-white dark:text-dark text-sm hover:bg-primary dark:hover:bg-primary dark:hover:text-white transition-all">
              Learn More About Us
            </button>
          </motion.div>
        </div>
      </div>
    </section>
  );
}
