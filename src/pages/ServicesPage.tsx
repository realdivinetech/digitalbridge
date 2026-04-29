import { motion } from "motion/react";
import Services from "../components/sections/Services";
import Process from "../components/sections/Process";
import Partnership from "../components/sections/Partnership";
import { Link } from "react-router-dom";
import { CheckCircle2, ChevronRight } from "lucide-react";
import PageHeader from "../components/layout/PageHeader";

export default function ServicesPage() {
  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="font-sans"
    >
      <PageHeader 
        caption="Our Capabilities"
        title={<>Specialized <span className="text-primary italic">Solutions.</span></>}
        subtitle="Bridging the gap between traditional publishing and the digital future of education with world-class engineering and pedagogical alignment."
      />
      <Services />

      {/* Detailed Services Breakdown */}
      <section className="py-24 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="space-y-32">
            {[
              {
                title: "Digital Publishing Architecture",
                desc: "We don't just convert PDF to EPUB. We build immersive learning experiences. Our architecture supports embedded assessments, interactive diagrams, and fluid layout delivery across all mobile and web platforms.",
                features: ["Interactive E-book Development", "Content Security & DRM", "Cross-Platform Optimization", "Embedded Multimedia"],
                image: "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&q=80&w=1000"
              },
              {
                title: "Curriculum Modernization",
                desc: "Working with leading educators, we redefine content for the digital-first student. Our curriculum resources are designed to improve retention by 40% through cognitive-load balancing and visual storytelling.",
                features: ["Subject Matter Expert Review", "Pedagogical Alignment", "Visual Asset Creation", "Teacher Support Guides"],
                image: "https://images.unsplash.com/photo-1544377193-33dcf4d68fb5?auto=format&fit=crop&q=80&w=1000"
              }
            ].map((detail, i) => (
              <div key={detail.title} className={`flex flex-col lg:flex-row gap-16 items-center ${i % 2 === 0 ? '' : 'lg:flex-row-reverse'}`}>
                <div className="flex-1">
                  <h2 className="font-display text-3xl md:text-4xl font-bold text-dark mb-6 tracking-tight">{detail.title}</h2>
                  <p className="text-gray text-lg leading-relaxed mb-8 font-medium">{detail.desc}</p>
                  <ul className="grid sm:grid-cols-2 gap-4">
                    {detail.features.map(f => (
                      <li key={f} className="flex items-center gap-2 text-dark font-bold text-sm">
                        <CheckCircle2 className="w-5 h-5 text-primary" />
                        {f}
                      </li>
                    ))}
                  </ul>
                  <div className="mt-10">
                    <Link to="/contact" className="inline-flex items-center gap-2 text-primary font-bold hover:gap-4 transition-all">
                      Inquire about this service <ChevronRight className="w-5 h-5" />
                    </Link>
                  </div>
                </div>
                <div className="flex-1 w-full translate-y-4">
                  <div className="aspect-video rounded-[2.5rem] overflow-hidden shadow-2xl relative group">
                    <img src={detail.image} alt={detail.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" referrerPolicy="no-referrer" />
                    <div className="absolute inset-0 bg-primary/5 group-hover:bg-transparent transition-colors" />
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      <Process />
      <Partnership />
    </motion.div>
  );
}
