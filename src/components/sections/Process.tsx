import { motion } from "motion/react";

const steps = [
  {
    title: "Eco-System Mapping",
    description: "We begin by analyzing the specific institutional landscape, identifying content gaps and accessibility barriers unique to the region.",
    number: "01",
    image: "https://images.unsplash.com/photo-1526628953301-3e589a6a8b74?auto=format&fit=crop&q=80&w=800"
  },
  {
    title: "Curriculum Innovation",
    description: "Our learning designers collaborate to build interactive content based on modern pedagogical frameworks and digital literacy standards.",
    number: "02",
    image: "https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=800"
  },
  {
    title: "Creative Production",
    description: "Refining every word and interaction. We execute high editorial standards across all digital and interactive formats to spark curiosity.",
    number: "03",
    image: "https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&q=80&w=800"
  },
  {
    title: "Knowledge Distribution",
    description: "Leveraging the Afrinoverse infrastructure to deliver knowledge assets seamlessly, empowering individuals through optimized learning paths.",
    number: "04",
    image: "https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&q=80&w=800"
  },
  {
    title: "Growth Analysis",
    description: "We monitor skill acquisition and engagement metrics, creating a dynamic feedback loop that evolves our content for real-world impact.",
    number: "05",
    image: "https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800"
  }
];

export default function Process() {
  return (
    <section className="py-24 bg-white dark:bg-dark font-sans transition-colors duration-300">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col md:flex-row md:items-end justify-between mb-24 gap-8">
          <div className="max-w-2xl">
            <span className="caption-mono text-primary">Our Methodology</span>
            <h2 className="heading-lg">
              Precision from <br /><span className="text-primary italic">Research to Results.</span>
            </h2>
            <p className="text-lg text-gray dark:text-white/60 font-medium leading-relaxed transition-colors">
              A systematic multi-stage workflow designed for institutional scaling and pedagogical integrity.
            </p>
          </div>
        </div>

        <div className="relative">
          <div className="absolute top-0 left-8 md:left-1/2 md:-translate-x-1/2 w-px h-full bg-dark/5 dark:bg-white/10 hidden md:block transition-colors" />

          <div className="space-y-24">
            {steps.map((step, i) => (
              <motion.div
                key={i}
                initial={{ opacity: 0, y: 30 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true, margin: "-100px" }}
                className={`relative flex flex-col ${i % 2 === 0 ? 'md:flex-row' : 'md:flex-row-reverse'} items-center gap-12 md:gap-0`}
              >
                <div className="absolute left-0 md:left-1/2 md:-translate-x-1/2 top-4 w-16 h-16 rounded-3xl bg-dark dark:bg-white text-white dark:text-dark shadow-2xl flex items-center justify-center z-10 font-bold font-display text-xl rotate-3 group-hover:rotate-0 transition-all duration-500">
                  {step.number}
                </div>

                <div className={`w-full md:w-1/2 ${i % 2 === 0 ? 'md:pr-24 text-left md:text-right' : 'md:pl-24 text-left'} pt-4`}>
                   <h3 className="text-2xl font-display font-bold text-dark dark:text-white mb-4 tracking-tight transition-colors">
                     {step.title}
                   </h3>
                   <p className="text-gray dark:text-white/60 leading-relaxed max-w-md ml-auto md:ml-0 font-medium transition-colors">
                     {step.description}
                   </p>
                </div>

                <div className={`w-full md:w-1/2 hidden md:flex ${i % 2 === 0 ? 'justify-start pl-24' : 'justify-end pr-24'}`}>
                   <div className="group w-full aspect-video bg-light/50 dark:bg-white/5 rounded-[2.5rem] border border-black/5 dark:border-white/5 relative overflow-hidden transition-all duration-500 hover:shadow-2xl">
                      <img 
                        src={step.image} 
                        alt={step.title} 
                        className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                        referrerPolicy="no-referrer"
                      />
                      <div className="absolute inset-0 bg-dark/20 group-hover:bg-dark/0 transition-colors duration-500" />
                   </div>
                </div>
              </motion.div>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}
