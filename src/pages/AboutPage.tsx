import { motion } from "motion/react";
import About from "../components/sections/About";
import WhyChooseUs from "../components/sections/WhyChooseUs";
import Stats from "../components/sections/Stats";
import { Link } from "react-router-dom";
import PageHeader from "../components/layout/PageHeader";

export default function AboutPage() {
  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="font-sans"
    >
      <PageHeader 
        caption="Our Identity"
        title={<>Pioneering the <br />Future of <span className="text-primary italic">Literacy.</span></>}
        subtitle="DigitalBridge Publishing Studio is the architectural engine for the next generation of global education, operating at the intersection of media and infrastructure."
      />

      <About />

      {/* Philosophy & Values */}
      <section className="py-24 bg-white dark:bg-dark transition-colors duration-300">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid lg:grid-cols-2 gap-20 items-center">
            <div>
              <h2 className="font-display text-4xl font-bold text-dark mb-8 tracking-tight">Our Core Philosophy</h2>
              <p className="text-gray text-lg leading-relaxed font-sm font-medium mb-10">
                We believe that education is the fundamental bridge to the future. In an era of rapid digital transformation, the way we consume, process, and share knowledge must evolve. Our philosophy blends the tactile permanence of physical books with the infinite reach of digital platforms.
              </p>
              
              <div className="grid sm:grid-cols-2 gap-8">
                {[
                  { title: "Inclusion", desc: "Crafting resources that reach rural and urban learners alike." },
                  { title: "Innovation", desc: "Constantly iterating on how content is delivered and absorbed." },
                  { title: "Integrity", desc: "Upholding the highest editorial and ethical standards." },
                  { title: "Impact", desc: "Measuring success by the progress of the students we serve." }
                ].map((value) => (
                  <div key={value.title} className="p-6 rounded-2xl bg-light border border-black/5 transition-transform hover:-translate-y-1">
                    <h4 className="font-bold text-dark mb-2">{value.title}</h4>
                    <p className="text-sm text-gray leading-soft">{value.desc}</p>
                  </div>
                ))}
              </div>
            </div>
            <div className="relative">
              <div className="aspect-[4/5] rounded-[3rem] overflow-hidden shadow-2xl">
                <img 
                  src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=1000" 
                  alt="Team Collaboration" 
                  className="w-full h-full object-cover"
                  referrerPolicy="no-referrer"
                />
              </div>
              <div className="absolute -bottom-10 -left-10 bg-primary p-12 rounded-[2rem] text-white shadow-xl hidden md:block">
                <div className="text-4xl font-display font-bold mb-1">10+</div>
                <div className="text-xs font-bold uppercase tracking-widest opacity-80">Years of Experience</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <WhyChooseUs />
      
      {/* Roadmap Section */}
      <section className="py-32 bg-dark dark:bg-dark/80 text-white overflow-hidden relative transition-colors duration-500">
        {/* Futuristic Background */}
        <div className="absolute inset-0 z-0">
          <img 
            src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&q=80&w=1600" 
            alt="" 
            className="w-full h-full object-cover opacity-10 grayscale brightness-50"
          />
          <div className="absolute inset-0 bg-gradient-to-b from-dark via-dark/95 to-dark" />
        </div>

        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
          <div className="text-center mb-24">
            <motion.span 
              initial={{ opacity: 0 }}
              whileInView={{ opacity: 1 }}
              viewport={{ once: true }}
              className="caption-mono text-primary"
            >
              Strategic Outlook
            </motion.span>
            <h2 className="heading-lg !text-white mb-6">Vision 2030 <span className="text-primary italic">Roadmap.</span></h2>
            <p className="text-white/40 max-w-xl mx-auto font-medium">Our strategic plan to redefine educational access across the continent through high-fidelity digital transformation.</p>
          </div>

          <div className="relative">
            <div className="absolute top-0 left-1/2 -translate-x-1/2 w-[1px] h-full bg-gradient-to-b from-primary/50 via-primary/5 to-transparent hidden md:block" />
            
            <div className="space-y-32">
              {[
                { 
                  year: "2024-2025", 
                  title: "Digital Expansion", 
                  desc: "Launching 50+ interactive e-books and adaptive learning platforms for secondary institutions.",
                  image: "https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&q=80&w=600"
                },
                { 
                  year: "2026-2027", 
                  title: "AI Integration", 
                  desc: "Implementing AI-driven content refinement and personalized student learning paths.",
                  image: "https://images.unsplash.com/photo-1485827404703-89b55fcc595e?auto=format&fit=crop&q=80&w=600"
                },
                { 
                  year: "2028-2030", 
                  title: "Pan-African Reach", 
                  desc: "Scaling our physical and digital infrastructure to 5 new regions across Africa.",
                  image: "https://images.unsplash.com/photo-1526772662000-3f88f10405ff?auto=format&fit=crop&q=80&w=600"
                }
              ].map((step, i) => (
                <div key={i} className={`flex flex-col md:flex-row gap-12 lg:gap-24 items-center ${i % 2 === 0 ? '' : 'md:flex-row-reverse'}`}>
                  <div className="flex-1">
                    <motion.div 
                      initial={{ opacity: 0, x: i % 2 === 0 ? -40 : 40 }}
                      whileInView={{ opacity: 1, x: 0 }}
                      viewport={{ once: true }}
                      transition={{ duration: 0.8 }}
                      className={`space-y-6 ${i % 2 === 0 ? 'md:text-right' : 'md:text-left'}`}
                    >
                      <div className="inline-block px-4 py-1 rounded-full bg-primary/20 border border-primary/30 text-primary font-mono text-sm font-bold">
                        {step.year}
                      </div>
                      <h3 className="text-3xl lg:text-4xl font-display font-bold">{step.title}</h3>
                      <p className="text-white/50 text-lg leading-relaxed max-w-md mx-auto md:mx-0 inline-block">{step.desc}</p>
                    </motion.div>
                  </div>
                  
                  <div className="relative z-10 w-16 h-16 rounded-2xl bg-dark border-2 border-primary flex items-center justify-center font-bold text-xl shadow-[0_0_20px_rgba(238,108,77,0.3)]">
                    {i + 1}
                  </div>

                  <div className="flex-1 w-full">
                    <motion.div
                      initial={{ opacity: 0, scale: 0.9 }}
                      whileInView={{ opacity: 1, scale: 1 }}
                      viewport={{ once: true }}
                      transition={{ duration: 1 }}
                      className="aspect-video rounded-[2.5rem] overflow-hidden border border-white/10"
                    >
                      <img src={step.image} alt={step.title} className="w-full h-full object-cover hover:scale-110 transition-all duration-1000" />
                    </motion.div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>

      <Stats />

      {/* Leadership Section */}
      <section className="py-24 bg-white dark:bg-dark transition-colors duration-300">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-20">
            <h2 className="font-display text-4xl font-bold text-dark dark:text-white mb-4 tracking-tight transition-colors">Our Stewardship</h2>
            <p className="text-gray dark:text-gray/50 max-w-xl mx-auto font-medium transition-colors">Guided by experts in pedagogy, digital transformation, and logistics.</p>
          </div>

          <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            {[
              { name: "Adewale Okon", role: "MD & Executive Director", image: "https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=400" },
              { name: "Dr. Elena Vance", role: "Head of Pedagogy", image: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=400" },
              { name: "Marcus Thorne", role: "Chief Content Officer", image: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=400" },
              { name: "Amara Simba", role: "Ecosystem Strategist", image: "https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=400" }
            ].map(member => (
              <div key={member.name} className="group">
                <div className="aspect-[3/4] rounded-[2.5rem] overflow-hidden mb-6 relative">
                  <img src={member.image} alt={member.name} className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                  <div className="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity" />
                </div>
                <h3 className="text-lg font-bold text-dark dark:text-white tracking-tight transition-colors">{member.name}</h3>
                <p className="text-sm text-primary font-bold uppercase tracking-widest">{member.role}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-24 bg-primary">
        <div className="max-w-4xl mx-auto px-4 text-center">
          <h2 className="font-display text-4xl md:text-5xl font-bold text-white mb-8 tracking-tight">Ready to shape the future?</h2>
          <p className="text-white/80 text-lg font-medium mb-10">We are always looking for visionary partners, authors, and institutions to join our ecosystem.</p>
          <div className="flex flex-col sm:flex-row justify-center gap-4">
            <Link to="/contact" className="pill-button bg-white text-primary hover:bg-dark hover:text-white transition-all">Work With Us</Link>
            <Link to="/services" className="pill-button bg-transparent border border-white text-white hover:bg-white hover:text-primary transition-all">Explore Solutions</Link>
          </div>
        </div>
      </section>
    </motion.div>
  );
}
