import { useState, useEffect } from "react";
import { motion, AnimatePresence } from "motion/react";
import { Download, FileText, Book, Presentation, ArrowRight, Search, CheckCircle2, Loader2 } from "lucide-react";
import { Link } from "react-router-dom";
import PageHeader from "../components/layout/PageHeader";

const resources = [
  {
    title: "Digital Transformation Playbook 2026",
    description: "A comprehensive guide for transitioning physical school infrastructure to hybrid digital environments.",
    type: "Whitepaper",
    icon: FileText,
    fileSize: "4.2 MB",
    category: "Strategy",
    image: "https://images.unsplash.com/photo-1497633762265-9a177c809852?auto=format&fit=crop&q=80&w=400"
  },
  {
    title: "The Future of Pedagogy in Africa",
    description: "Research-backed insights into how localized content improves learning outcomes in secondary schools.",
    type: "e-Book",
    icon: Book,
    fileSize: "8.1 MB",
    category: "Research",
    image: "https://images.unsplash.com/photo-1544377193-33dcf4d68fb5?auto=format&fit=crop&q=80&w=400"
  },
  {
    title: "Case Study: West African Math Hub",
    description: "How we scaled math resources to 500+ schools in 6 months using the Afrinoverse network.",
    type: "Case Study",
    icon: Presentation,
    fileSize: "2.5 MB",
    category: "Impact",
    image: "https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&q=80&w=400"
  },
  {
    title: "Institutional Partnership Guide",
    description: "A step-by-step framework for schools and ministries exploring digital integration with Digital Bridge.",
    type: "Guide",
    icon: FileText,
    fileSize: "1.8 MB",
    category: "Operations",
    image: "https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&q=80&w=400"
  }
];

function DownloadButton() {
  const [status, setStatus] = useState<"idle" | "downloading" | "completed">("idle");

  const handleDownload = () => {
    if (status !== "idle") return;
    
    setStatus("downloading");
    
    // Simulate a download delay
    setTimeout(() => {
      setStatus("completed");
      
      // Reset back to idle after some time
      setTimeout(() => {
        setStatus("idle");
      }, 3000);
    }, 1500);
  };

  return (
    <button 
      onClick={handleDownload}
      disabled={status !== "idle"}
      className={`flex items-center gap-2 font-bold transition-all ${
        status === "completed" ? "text-primary" : "text-dark dark:text-white hover:gap-4"
      }`}
    >
      <AnimatePresence mode="wait">
        {status === "idle" && (
          <motion.div
            key="idle"
            initial={{ opacity: 0, x: -10 }}
            animate={{ opacity: 1, x: 0 }}
            exit={{ opacity: 0, x: 10 }}
            className="flex items-center gap-2"
          >
            Download Resource <Download className="w-5 h-5 text-primary" />
          </motion.div>
        )}
        {status === "downloading" && (
          <motion.div
            key="loading"
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            className="flex items-center gap-2 text-primary"
          >
            Preparing PDF... <Loader2 className="w-5 h-5 animate-spin" />
          </motion.div>
        )}
        {status === "completed" && (
          <motion.div
            key="completed"
            initial={{ opacity: 0, scale: 0.8 }}
            animate={{ opacity: 1, scale: 1 }}
            className="flex items-center gap-2 text-primary"
          >
            Download Started <CheckCircle2 className="w-5 h-5" />
          </motion.div>
        )}
      </AnimatePresence>
    </button>
  );
}

export default function ResourcesPage() {
  const [searchQuery, setSearchQuery] = useState("");

  const filteredResources = resources.filter(res => 
    res.title.toLowerCase().includes(searchQuery.toLowerCase()) || 
    res.description.toLowerCase().includes(searchQuery.toLowerCase()) ||
    res.category.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="font-sans"
    >
      <PageHeader 
        caption="Knowledge Base"
        title={<>Free <span className="text-primary italic">Resources.</span></>}
        subtitle="Downloadable guides, whitepapers, and research reports to help you navigate the landscape of modern education and digital publishing."
      />

      {/* Resource Grid */}
      <section className="py-24 bg-light dark:bg-dark/50 min-h-[600px] transition-colors duration-300">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          {/* Search Bar */}
          <div className="max-w-2xl mx-auto mb-20">
            <div className="relative group">
              <Search className="absolute left-6 top-1/2 -translate-y-1/2 text-gray group-focus-within:text-primary transition-colors w-5 h-5" />
              <input 
                type="text"
                placeholder="Search by keyword, category, or topic..."
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                className="w-full bg-white dark:bg-white/5 border border-black/5 dark:border-white/10 rounded-full py-5 pl-16 pr-8 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all font-medium text-dark dark:text-white placeholder:text-gray/50 shadow-sm"
              />
            </div>
            {searchQuery && (
              <p className="mt-4 text-center text-sm text-gray dark:text-white/60 font-medium tracking-wide">
                Showing results for "<span className="text-primary">{searchQuery}</span>"
              </p>
            )}
          </div>

          <div className="grid md:grid-cols-2 gap-8">
            <AnimatePresence mode="popLayout">
              {filteredResources.map((res, i) => (
                <motion.div
                  key={res.title}
                  layout
                  initial={{ opacity: 0, scale: 0.95 }}
                  animate={{ opacity: 1, scale: 1 }}
                  exit={{ opacity: 0, scale: 0.95 }}
                  transition={{ duration: 0.4, delay: i * 0.05 }}
                  className="bg-white dark:bg-white/5 p-0 rounded-[2.5rem] border border-black/5 dark:border-white/5 shadow-sm group hover:border-primary/20 transition-all overflow-hidden flex flex-col"
                >
                  <div className="aspect-[2/1] overflow-hidden relative">
                    <img src={res.image} alt={res.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
                    <div className="absolute top-6 left-6 w-12 h-12 rounded-2xl bg-white/90 dark:bg-dark/80 backdrop-blur-md flex items-center justify-center text-primary shadow-xl">
                      <res.icon className="w-6 h-6" />
                    </div>
                    <div className="absolute top-6 right-6 px-3 py-1 bg-primary text-white text-[9px] font-black uppercase tracking-widest rounded-full">
                       {res.category}
                    </div>
                  </div>
                  
                  <div className="p-8 md:p-10 flex-1 flex flex-col">
                    <div className="flex items-center gap-3 mb-4">
                      <span className="text-[10px] font-bold text-primary uppercase tracking-widest">{res.type}</span>
                      <span className="text-[10px] font-bold text-gray dark:text-white/40 uppercase tracking-widest bg-light dark:bg-white/10 px-2 py-0.5 rounded transition-colors">PDF • {res.fileSize}</span>
                    </div>
                    <h3 className="text-2xl font-display font-bold text-dark dark:text-white mb-4 tracking-tight group-hover:text-primary transition-colors">
                      {res.title}
                    </h3>
                    <p className="text-gray dark:text-white/60 text-base leading-relaxed mb-10 font-medium transition-colors">
                      {res.description}
                    </p>
                    <div className="mt-auto pt-6 border-t border-black/5 dark:border-white/5">
                      <DownloadButton />
                    </div>
                  </div>
                </motion.div>
            ))}
            </AnimatePresence>
          </div>

          {filteredResources.length === 0 && (
            <motion.div 
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              className="text-center py-20"
            >
              <div className="w-20 h-20 bg-gray/5 dark:bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                <Search className="w-8 h-8 text-gray/30 dark:text-white/30" />
              </div>
              <h3 className="text-xl font-bold text-dark dark:text-white mb-2 transition-colors">No resources found</h3>
              <p className="text-gray dark:text-white/60 font-medium transition-colors">Try searching for different keywords or categories.</p>
              <button 
                onClick={() => setSearchQuery("")}
                className="mt-6 text-primary font-bold hover:underline"
              >
                Clear search
              </button>
            </motion.div>
          )}
        </div>
      </section>

      {/* Lead Generation CTA */}
      <section className="py-24 bg-white dark:bg-dark border-y border-black/5 dark:border-white/5 transition-colors duration-300">
        <div className="max-w-4xl mx-auto px-4 text-center">
          <h2 className="font-display text-4xl font-bold text-dark dark:text-white mb-6 tracking-tight transition-colors">Need a custom solution?</h2>
          <p className="text-gray dark:text-white/60 text-lg mb-10 leading-relaxed font-medium transition-colors">
            Beyond these resources, we offer personalized consulting for large-scale institutional projects.
          </p>
          <Link to="/contact" className="pill-button bg-primary text-white hover:bg-dark dark:hover:bg-white dark:hover:text-dark transition-all inline-flex items-center gap-3">
            Request Strategy Session <ArrowRight className="w-4 h-4" />
          </Link>
        </div>
      </section>
    </motion.div>
  );
}
