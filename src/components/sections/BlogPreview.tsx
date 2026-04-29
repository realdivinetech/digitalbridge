import { motion } from "motion/react";

const posts = [
  {
    title: "The Future of Hybrid Learning in Post-Digital Nigeria",
    date: "April 24, 2026",
    category: "Insights",
    image: "https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "5 Strategies for Designing Impact-Focused Curriculum",
    date: "April 18, 2026",
    category: "Guides",
    image: "https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&q=80&w=600"
  },
  {
    title: "How DigitalBridge is Scaling Institutional Access",
    date: "April 12, 2026",
    category: "Announcements",
    image: "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600"
  }
];

export default function BlogPreview() {
  return (
    <section id="insights" className="py-24 bg-light dark:bg-dark transition-colors duration-300 font-sans">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col md:flex-row md:justify-between md:items-end mb-16 gap-6">
          <div>
            <h2 className="font-display text-5xl font-bold text-dark dark:text-white mb-4 tracking-tight transition-colors">Latest Insights</h2>
            <p className="text-dark/60 dark:text-white/60 max-w-md font-medium transition-colors">Exploring the intersection of technology, education, and publishing excellence.</p>
          </div>
          <button className="text-[11px] font-bold text-primary underline decoration-2 underline-offset-8 uppercase tracking-[0.2em] transition-all hover:tracking-[0.4em] self-start md:self-auto">
            View All Articles
          </button>
        </div>

        <div className="grid md:grid-cols-3 gap-8">
          {posts.map((post, i) => (
            <motion.div
              key={i}
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: i * 0.1 }}
              className="group bg-white dark:bg-white/5 rounded-3xl border border-black/5 dark:border-white/5 hover:border-primary/20 transition-all shadow-sm flex flex-col overflow-hidden"
            >
              <div className="aspect-[16/10] overflow-hidden">
                <img 
                  src={post.image} 
                  alt={post.title} 
                  className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                  referrerPolicy="no-referrer"
                />
              </div>
              <div className="p-8 flex flex-col flex-1 justify-between">
                <div>
                  <span className="text-[10px] font-bold text-primary uppercase mb-4 block tracking-[0.2em]">{post.category}</span>
                  <h3 className="text-xl font-display font-bold text-dark dark:text-white leading-tight group-hover:text-primary transition-colors tracking-tight line-clamp-2">
                    {post.title}
                  </h3>
                </div>
                <div className="flex items-center justify-between border-t border-black/5 dark:border-white/5 pt-6 mt-6 transition-colors">
                  <span className="text-[11px] font-bold text-dark/30 dark:text-white/30 uppercase tracking-wide transition-colors">{post.date}</span>
                  <span className="text-primary font-bold group-hover:translate-x-2 transition-transform">→</span>
                </div>
              </div>
            </motion.div>
          ))}
        </div>
      </div>
    </section>
  );
}
