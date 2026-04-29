import { motion } from "motion/react";
import BlogPreview from "../components/sections/BlogPreview";
import { Search, Filter, BookOpen, Clock, ArrowRight } from "lucide-react";
import { Link } from "react-router-dom";
import PageHeader from "../components/layout/PageHeader";

const categories = ["All", "Digital Literacy", "Publishing Trends", "Educational Tech", "Success Stories"];

const featuredPost = {
  title: "The 2026 State of Digital Learning in Secondary Schools",
  desc: "A comprehensive analysis of how interactive content is reshaping student outcomes across emerging markets.",
  image: "https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=1200",
  author: "Sarah Jenkins",
  date: "Oct 12, 2025",
  readTime: "12 min read"
};

export default function InsightsPage() {
  return (
    <motion.div
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      exit={{ opacity: 0 }}
      className="font-sans"
    >
      <PageHeader 
        caption="Digital Library"
        title={<>Global <span className="text-primary italic">Insights.</span></>}
        subtitle="Discover the stories, research, and technical shifts defining the future of educational publishing and digital literacy."
      />

      {/* Featured Insight */}
      <section className="py-24 bg-white dark:bg-dark transition-colors duration-300">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="bg-light dark:bg-white/5 rounded-[3rem] overflow-hidden grid lg:grid-cols-2 shadow-2xl">
            <div className="aspect-video lg:aspect-auto">
              <img src={featuredPost.image} alt={featuredPost.title} className="w-full h-full object-cover" />
            </div>
            <div className="p-8 md:p-16 flex flex-col justify-center">
              <div className="flex items-center gap-3 mb-6">
                <span className="bg-primary text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Featured</span>
                <span className="text-gray text-xs font-bold uppercase tracking-widest">Industry Report</span>
              </div>
              <h2 className="font-display text-3xl md:text-4xl font-bold text-dark mb-6 tracking-tight leading-tight">
                {featuredPost.title}
              </h2>
              <p className="text-gray text-lg mb-8 leading-relaxed font-medium">
                {featuredPost.desc}
              </p>
              <div className="flex items-center gap-6 mb-10 pb-10 border-b border-black/5">
                <div className="flex items-center gap-2">
                  <div className="w-10 h-10 rounded-full bg-dark/10" />
                  <div className="text-xs">
                    <div className="font-bold text-dark">{featuredPost.author}</div>
                    <div className="text-gray/60">Lead Researcher</div>
                  </div>
                </div>
                <div className="flex items-center gap-4 text-[11px] font-bold text-gray uppercase tracking-widest">
                  <span className="flex items-center gap-1"><Clock className="w-3 h-3" /> {featuredPost.readTime}</span>
                  <span>{featuredPost.date}</span>
                </div>
              </div>
              <button className="pill-button bg-dark text-white text-sm hover:bg-primary transition-colors inline-block text-center sm:w-fit">
                Read Full Report
              </button>
            </div>
          </div>
        </div>
      </section>

      {/* Categories & Search */}
      <section className="py-12 border-y border-black/5 dark:border-white/5 bg-light/50 dark:bg-dark/50 sticky top-[80px] z-30 backdrop-blur-sm">
        <div className="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-8">
          <div className="flex items-center gap-4 overflow-x-auto pb-4 md:pb-0 w-full md:w-auto scrollbar-hide">
            {categories.map((cat, i) => (
              <button 
                key={cat} 
                className={`px-6 py-2 rounded-full text-xs font-bold whitespace-nowrap transition-all ${i === 0 ? 'bg-primary text-white shadow-lg shadow-primary/20' : 'bg-white text-gray hover:bg-black/5'}`}
              >
                {cat}
              </button>
            ))}
          </div>
          <div className="relative w-full md:w-64">
            <Search className="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray" />
            <input 
              type="text" 
              placeholder="Search insights..." 
              className="w-full bg-white border border-black/5 rounded-full pl-12 pr-6 py-3 text-sm font-medium outline-none focus:ring-2 focus:ring-primary/20"
            />
          </div>
        </div>
      </section>

      <BlogPreview />

      {/* Featured Resource Download */}
      <section className="py-24 bg-dark">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="bg-primary/10 border border-primary/20 rounded-[3rem] p-8 md:p-20 relative overflow-hidden">
            <div className="absolute -right-20 -bottom-20 w-80 h-80 bg-primary opacity-10 rounded-full blur-3xl animate-pulse" />
            
            <div className="relative z-10 grid lg:grid-cols-2 gap-16 items-center">
              <div>
                <h2 className="font-display text-4xl font-bold text-white mb-6">Free Resource: The Digital Transformation Playbook</h2>
                <p className="text-white/60 text-lg mb-10 leading-relaxed font-medium">
                  A comprehensive guide for school administrators looking to transition from traditional print to 100% digital curriculum infrastructure.
                </p>
                <div className="flex flex-col sm:flex-row gap-4">
                  <button className="pill-button bg-white text-primary hover:bg-dark hover:text-white transition-all text-sm">Download eBook (PDF)</button>
                  <Link to="/resources" className="pill-button bg-transparent border border-white/20 text-white hover:bg-white/10 transition-all text-sm inline-flex items-center justify-center">Browse All Resources</Link>
                </div>
              </div>
              <div className="hidden lg:block">
                 <div className="aspect-[3/4] max-w-[300px] mx-auto bg-white rounded-2xl shadow-2xl p-8 flex flex-col justify-between border-8 border-white/20">
                    <div className="space-y-4">
                      <div className="w-12 h-1 bg-primary rounded-full" />
                      <h3 className="text-2xl font-bold text-dark leading-tight">Redefining Education in Africa</h3>
                      <div className="h-4 w-full bg-light rounded" />
                      <div className="h-4 w-3/4 bg-light rounded" />
                    </div>
                    <div className="text-[10px] font-black text-primary uppercase tracking-widest mt-auto">DigitalBridge x Afrinoverse</div>
                 </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Newsletter Section */}
      <section className="py-24 bg-white dark:bg-dark transition-colors duration-300">
        <div className="max-w-4xl mx-auto px-4 text-center">
          <div className="mb-12">
            <div className="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center text-primary mx-auto mb-6">
              <BookOpen className="w-8 h-8" />
            </div>
            <h2 className="text-3xl font-bold text-dark mb-4">Stay at the Forefront of Education</h2>
            <p className="text-gray font-medium">Weekly insights delivered directly to your inbox. No fluff, just results of our ongoing research.</p>
          </div>
          <div className="flex flex-col sm:flex-row justify-center gap-4 max-w-lg mx-auto">
            <input type="email" placeholder="Enter your business email" className="bg-light border border-black/5 rounded-2xl px-6 py-4 flex-1 outline-none focus:ring-2 focus:ring-primary font-medium" />
            <button className="bg-primary text-white font-bold px-8 py-4 rounded-2xl shadow-xl hover:shadow-primary/20 transition-all">Subscribe Now</button>
          </div>
          <p className="mt-6 text-[11px] text-gray uppercase font-bold tracking-widest opacity-40">Join 12,000+ educational leaders worldwide.</p>
        </div>
      </section>
    </motion.div>
  );
}
