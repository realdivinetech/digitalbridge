import { motion } from "motion/react";
import { Link } from "react-router-dom";
import { ChevronRight } from "lucide-react";

const books = [
  {
    title: "Digital Math Series",
    vol: "Vol. 1: Foundations",
    image: "https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&q=80&w=600",
    cat: "Secondary Education",
    id: "DB-492"
  },
  {
    title: "Future Literacies",
    vol: "Interactive Edition",
    image: "https://images.unsplash.com/photo-1497633762265-9a177c809852?auto=format&fit=crop&q=80&w=600",
    cat: "Digital Skills",
    id: "DB-811"
  },
  {
    title: "Global Eco-Systems",
    vol: "Annotated Resource",
    image: "https://images.unsplash.com/photo-1566121316354-91b3563a2fa8?auto=format&fit=crop&q=80&w=600",
    cat: "Sciences",
    id: "DB-325"
  }
];

export default function FeaturedBooks() {
  return (
    <section className="py-24 bg-light dark:bg-dark/50 font-sans overflow-hidden transition-colors duration-300">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col lg:flex-row lg:items-end justify-between mb-20 gap-8">
          <div className="max-w-2xl">
            <span className="caption-mono text-primary">Media Catalog</span>
            <h2 className="heading-lg">
              Featured <span className="text-primary italic">Publications.</span>
            </h2>
          </div>
          <Link to="/services" className="inline-flex items-center gap-3 text-dark dark:text-white font-bold hover:text-primary transition-all pb-2 group border-b border-black/5 dark:border-white/5 lg:border-none">
            Browse All Media <div className="p-2 rounded-full border border-black/5 dark:border-white/10 group-hover:border-primary group-hover:bg-primary group-hover:text-white transition-all"><ChevronRight className="w-4 h-4" /></div>
          </Link>
        </div>

        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-12">
          {books.map((book, i) => (
            <motion.div
              key={i}
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ delay: i * 0.1, duration: 1, ease: [0.16, 1, 0.3, 1] }}
              className="group perspective-1000 relative"
            >
              <div className="relative aspect-[3.2/4] rounded-[3rem] overflow-hidden mb-8 shadow-premium transition-all duration-700 group-hover:shadow-primary/30 bg-dark dark:bg-black group-hover:-translate-y-3">
                <img src={book.image} alt={book.title} className="w-full h-full object-cover transition-all duration-1000 group-hover:scale-110 opacity-70 group-hover:opacity-100" />
                <div className="absolute inset-0 bg-gradient-to-t from-dark/95 via-dark/10 to-transparent opacity-90" />
                
                {/* Catalog Badge */}
                <div className="absolute top-8 right-8 w-14 h-14 rounded-full border border-white/20 flex items-center justify-center backdrop-blur-3xl bg-white/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 scale-90 group-hover:scale-100">
                   <div className="w-1.5 h-1.5 rounded-full bg-primary" />
                </div>

                <div className="absolute bottom-12 left-10 right-10">
                   <div className="caption-mono text-primary !mb-4 opacity-80">{book.cat}</div>
                   <h3 className="text-3xl font-display font-bold text-white tracking-tighter leading-[0.95] mb-5 group-hover:text-primary transition-colors text-balance">{book.title}</h3>
                   <div className="flex items-center gap-4">
                      <span className="text-white/40 text-[10px] font-mono tracking-widest uppercase">{book.vol}</span>
                      <div className="h-[1px] flex-1 bg-white/10" />
                      <span className="text-primary font-bold text-[10px] uppercase tracking-[0.2em]">{book.id}</span>
                   </div>
                </div>
              </div>
            </motion.div>
          ))}
        </div>
      </div>
    </section>
  );
}
