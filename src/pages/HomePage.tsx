import Hero from "../components/sections/Hero";
import About from "../components/sections/About";
import Services from "../components/sections/Services";
import WhyChooseUs from "../components/sections/WhyChooseUs";
import Stats from "../components/sections/Stats";
import Process from "../components/sections/Process";
import Testimonials from "../components/sections/Testimonials";
import Partnership from "../components/sections/Partnership";
import BlogPreview from "../components/sections/BlogPreview";
import Contact from "../components/sections/Contact";
import { motion } from "motion/react";
import { ArrowUpRight } from "lucide-react";
import { Link } from "react-router-dom";

const projects = [
  {
    title: "Regional Math Digital Suite",
    client: "Minister of Education, West Africa",
    desc: "A complete overhaul of secondary school mathematics materials into a 100% interactive digital suite.",
    image: "https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "Eco-Literacy Series",
    client: "Global Sustainability Foundation",
    desc: "Developing a 10-part book series focused on environmental stewardship for high school students.",
    image: "https://images.unsplash.com/photo-1497633762265-9a177c809852?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "Adaptive Learning Engine",
    client: "Elite School Network",
    desc: "Custom AI-driven content refinement for a network of 40+ private secondary schools.",
    image: "https://images.unsplash.com/photo-1510070112810-d4e9a46d9e91?auto=format&fit=crop&q=80&w=600"
  }
];

import FeaturedBooks from "../components/sections/FeaturedBooks";

export default function HomePage() {
  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="font-sans"
    >
      <Hero />
      
      {/* Ecosystem Section */}
      <section className="py-24 bg-dark dark:bg-dark/80 overflow-hidden transition-colors duration-500">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
           <div className="absolute top-0 right-0 w-96 h-96 bg-primary opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2" />
           
           <div className="grid lg:grid-cols-2 gap-16 items-center">
             <motion.div
               initial={{ opacity: 0, x: -30 }}
               whileInView={{ opacity: 1, x: 0 }}
               viewport={{ once: true }}
             >
               <span className="text-primary font-bold text-[10px] uppercase tracking-[0.3em] mb-4 block">Part of Afrinoverse</span>
               <h2 className="text-4xl md:text-5xl font-display font-bold text-white mb-8 tracking-tight">The Ecosystem of <span className="text-primary">Impact.</span></h2>
               <p className="text-white/60 text-lg mb-10 leading-relaxed font-medium">
                 DigitalBridge operates as a cornerstone of the Afrinoverse Ecosystem. We leverage a parent network of digital logistics, infrastructure, and financial technology to ensure that educational resources are not just created, but delivered to those who need them most.
               </p>
               <div className="grid grid-cols-2 gap-6">
                 {["Unified Logistics", "Digital Reach", "Fintech Integration", "Cultural Integrity"].map(item => (
                   <div key={item} className="flex items-center gap-3 text-white font-bold text-sm">
                     <div className="w-2 h-2 rounded-full bg-primary" />
                     {item}
                   </div>
                 ))}
               </div>
             </motion.div>
             <div className="relative aspect-square lg:aspect-video rounded-[3rem] overflow-hidden bg-primary/10 flex items-center justify-center p-12 border border-white/5">
                <div className="text-center">
                  <div className="text-6xl font-display font-black text-white/20 mb-4 tracking-tighter italic uppercase">AFRINOVERSE</div>
                  <div className="p-8 bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl">
                     <div className="w-12 h-12 bg-primary rounded-xl flex items-center justify-center text-white font-black text-xl mx-auto mb-4 italic">DB</div>
                     <div className="text-white font-bold tracking-tight">DigitalBridge Engine</div>
                  </div>
                </div>
             </div>
           </div>
        </div>
      </section>

      <About />
      <FeaturedBooks />
      <Services />

      {/* Featured Projects */}
      <section className="py-24 bg-white dark:bg-dark transition-colors duration-300">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col md:flex-row md:items-end justify-between mb-20 gap-8">
            <div className="max-w-2xl">
              <span className="text-primary font-bold text-[10px] uppercase tracking-[0.3em] mb-4 block">Case Studies</span>
              <h2 className="text-4xl md:text-5xl font-display font-bold text-dark dark:text-white tracking-tight transition-colors">Proven Results in <span className="text-primary">Publishing.</span></h2>
            </div>
            <Link to="/services" className="text-sm font-bold text-dark dark:text-white hover:text-primary transition-all flex items-center gap-2 mb-2">
              View All Solutions <ArrowUpRight className="w-4 h-4" />
            </Link>
          </div>

          <div className="grid md:grid-cols-3 gap-8">
            {projects.map((project, i) => (
              <motion.div
                key={i}
                initial={{ opacity: 0, y: 20 }}
                whileInView={{ opacity: 1, y: 0 }}
                viewport={{ once: true }}
                transition={{ delay: i * 0.1 }}
                className="group cursor-pointer"
              >
                <div className="aspect-[4/3] rounded-[2.5rem] overflow-hidden mb-8 shadow-lg relative">
                  <img src={project.image} alt={project.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" referrerPolicy="no-referrer" />
                  <div className="absolute inset-0 bg-dark/20 group-hover:bg-dark/0 transition-colors" />
                </div>
                <div className="text-[10px] font-bold text-primary uppercase tracking-widest mb-3">{project.client}</div>
                <h3 className="text-xl font-bold text-dark dark:text-white mb-4 tracking-tight group-hover:text-primary transition-colors">{project.title}</h3>
                <p className="text-gray dark:text-white/60 text-sm font-medium leading-relaxed transition-colors">{project.desc}</p>
              </motion.div>
            ))}
          </div>
        </div>
      </section>

      <WhyChooseUs />
      <Stats />
      <Process />
      <Testimonials />
      <BlogPreview />

      {/* Resources CTA */}
      <section className="py-24 bg-primary text-white font-sans overflow-hidden relative">
        <div className="absolute top-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2" />
        <div className="max-w-7xl mx-auto px-4 text-center relative z-10">
          <span className="text-[10px] font-bold text-white/60 uppercase tracking-[0.3em] mb-4 block">Knowledge Share</span>
          <h2 className="text-4xl md:text-5xl font-display font-bold mb-8 tracking-tight">Access our institutional <br />resource library.</h2>
          <Link to="/resources" className="pill-button bg-white text-primary hover:bg-dark hover:text-white transition-all inline-flex items-center gap-3">
            Browse All Resources <ArrowUpRight className="w-4 h-4" />
          </Link>
        </div>
      </section>

      <Partnership />
      <Contact />
    </motion.div>
  );
}
