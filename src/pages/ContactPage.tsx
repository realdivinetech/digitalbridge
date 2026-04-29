import { motion } from "motion/react";
import Contact from "../components/sections/Contact";
import { Plus, Minus } from "lucide-react";
import { useState } from "react";
import PageHeader from "../components/layout/PageHeader";

const faqs = [
  {
    q: "What types of educational institutions do you work with?",
    a: "We partner with K-12 schools, higher education institutions, and governmental education ministries to create scalable digital and physical publishing solutions."
  },
  {
    q: "Do you offer custom curriculum development?",
    a: "Yes, our team of experts works closely with partners to develop research-backed, localized curriculum materials that align with specific national and regional standards."
  },
  {
    q: "How does the DigitalBridge-Afrinoverse partnership work?",
    a: "DigitalBridge is the specialized publishing arm within the broader Afrinoverse Ecosystem, leveraging integrated digital infrastructure to ensure educational content is accessible across multiple platforms."
  },
  {
    q: "How long does a typical publishing project take?",
    a: "Timelines vary depending on complexity. A standard textbook project ranges from 3-6 months, while digital platform integrations may take 2-4 months."
  }
];

export default function ContactPage() {
  const [openIndex, setOpenIndex] = useState<number | null>(0);

  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="font-sans"
    >
      <PageHeader 
        caption="Direct Support"
        title={<>Get in <span className="text-primary italic">Touch.</span></>}
        subtitle="Whether you have a specific proposal or just want to explore a potential collaboration, our global team is ready to connect and architect solutions together."
      />

      <Contact />

      {/* FAQ Section */}
      <section className="py-32 bg-white dark:bg-dark transition-colors duration-300 relative overflow-hidden">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid lg:grid-cols-2 gap-20 items-center">
            <div className="order-2 lg:order-1">
              <div className="mb-16">
                <span className="caption-mono text-primary">Inquiries</span>
                <h2 className="heading-lg mb-4">Frequently Asked <span className="text-primary italic">Questions.</span></h2>
                <p className="text-gray font-medium">Quick answers to common inquiries about our services, technology, and collaboration models.</p>
              </div>

              <div className="space-y-4">
                {faqs.map((faq, i) => (
                  <div 
                    key={i} 
                    className={`border rounded-3xl transition-all duration-300 ${openIndex === i ? 'border-primary bg-primary/5 shadow-premium' : 'border-black/5 hover:border-black/10'}`}
                  >
                    <button 
                      onClick={() => setOpenIndex(openIndex === i ? null : i)}
                      className="w-full px-8 py-6 text-left flex justify-between items-center gap-4"
                    >
                      <span className="font-bold text-dark text-lg">{faq.q}</span>
                      <div className={`shrink-0 w-8 h-8 rounded-full flex items-center justify-center transition-all ${openIndex === i ? 'bg-primary text-white rotate-180' : 'bg-light text-dark'}`}>
                        {openIndex === i ? <Minus className="w-4 h-4" /> : <Plus className="w-4 h-4" />}
                      </div>
                    </button>
                    <motion.div
                      initial={false}
                      animate={{ height: openIndex === i ? "auto" : 0, opacity: openIndex === i ? 1 : 0 }}
                      className="overflow-hidden"
                    >
                      <div className="px-8 pb-8 text-gray text-base leading-relaxed font-sm font-medium">
                        {faq.a}
                      </div>
                    </motion.div>
                  </div>
                ))}
              </div>
            </div>
            
            <div className="order-1 lg:order-2">
              <motion.div
                initial={{ opacity: 0, scale: 0.9 }}
                whileInView={{ opacity: 1, scale: 1 }}
                viewport={{ once: true }}
                className="relative aspect-square rounded-[4rem] overflow-hidden shadow-2xl"
              >
                <img 
                  src="https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&q=80&w=1000" 
                  alt="Customer Support and Strategy" 
                  className="w-full h-full object-cover"
                />
                <div className="absolute inset-0 bg-primary/10 mix-blend-multiply" />
                <div className="absolute top-10 right-10 glass-card p-6 rounded-3xl border-white/20 backdrop-blur-2xl">
                   <div className="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-white mb-4">
                      <Plus className="w-6 h-6" />
                   </div>
                   <div className="caption-mono text-dark !mb-0 text-[10px]">Knowledge Base :: Active</div>
                </div>
              </motion.div>
            </div>
          </div>
        </div>
      </section>

      {/* Office Locations */}
      <section className="py-32 bg-light dark:bg-dark/50 relative transition-colors duration-500">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-20">
             <span className="caption-mono text-primary">Global Reach</span>
             <h2 className="heading-lg">Regional <span className="text-primary italic">Hubs.</span></h2>
          </div>
          
          <div className="grid md:grid-cols-3 gap-8">
            {[
              { region: "Global HQ", city: "London, UK", address: "Tech City Central, EC1", email: "hq@digitalbridge.io", image: "https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&q=80&w=600" },
              { region: "Regional Hub", city: "Lagos, Nigeria", address: "Victoria Island Business District", email: "west-africa@digitalbridge.io", image: "https://images.unsplash.com/photo-1542667261-0b3d69968edf?auto=format&fit=crop&q=80&w=600" },
              { region: "Regional Hub", city: "Nairobi, Kenya", address: "Upper Hill Tech Towers", email: "east-africa@digitalbridge.io", image: "https://images.unsplash.com/photo-1549488344-1f9b8d2bd1f3?auto=format&fit=crop&q=80&w=600" }
            ].map(loc => (
              <div key={loc.city} className="bg-white dark:bg-white/5 rounded-[3rem] overflow-hidden shadow-sm border border-black/5 dark:border-white/5 group hover:shadow-premium transition-all">
                <div className="h-48 overflow-hidden relative">
                  <img src={loc.image} alt={loc.city} className="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-110" />
                  <div className="absolute inset-0 bg-primary/10 group-hover:bg-transparent transition-colors" />
                </div>
                <div className="p-10">
                  <span className="text-[10px] font-bold text-primary uppercase tracking-widest block mb-4">{loc.region}</span>
                  <h3 className="text-2xl font-display font-bold text-dark mb-4 tracking-tight group-hover:text-primary transition-colors">{loc.city}</h3>
                  <p className="text-gray text-base mb-8 font-medium leading-relaxed">{loc.address}</p>
                  <a href={`mailto:${loc.email}`} className="text-sm font-bold text-dark hover:text-primary transition-colors border-b border-primary/20 pb-1">{loc.email}</a>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>
    </motion.div>
  );
}
