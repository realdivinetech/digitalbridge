import { motion } from "motion/react";
import { ReactNode } from "react";

interface PageHeaderProps {
  title: string | ReactNode;
  subtitle: string;
  caption: string;
}

export default function PageHeader({ title, subtitle, caption }: PageHeaderProps) {
  return (
    <div className="bg-light dark:bg-dark pt-44 pb-32 relative overflow-hidden transition-colors duration-500">
      {/* Background Decor */}
      <div className="absolute inset-0 z-0 opacity-[0.03] dark:opacity-[0.07] pointer-events-none" 
           style={{ backgroundImage: `linear-gradient(currentColor 1px, transparent 1px), linear-gradient(90deg, currentColor 1px, transparent 1px)`, backgroundSize: '60px 60px' }} />
      
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="max-w-4xl mx-auto text-center">
          <motion.span 
            initial={{ opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.6 }}
            className="caption-mono text-primary"
          >
            {caption}
          </motion.span>
          
          <motion.h1 
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ delay: 0.1, duration: 0.8, ease: [0.16, 1, 0.3, 1] }}
            className="font-display text-5xl md:text-7xl lg:text-8xl font-bold tracking-tighter leading-[0.9] mb-8 text-balance text-dark dark:text-white transition-colors"
          >
            {title}
          </motion.h1>
          
          <motion.p 
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            transition={{ delay: 0.3, duration: 1 }}
            className="text-lg md:text-xl max-w-2xl mx-auto font-medium leading-relaxed text-balance text-dark/60 dark:text-white/50 transition-colors"
          >
            {subtitle}
          </motion.p>
        </div>
      </div>

      {/* Decorative Orbs */}
      <div className="absolute top-1/2 left-0 -translate-x-1/2 w-[30vw] h-[30vw] bg-primary/5 rounded-full blur-[100px] pointer-events-none" />
      <div className="absolute bottom-0 right-0 translate-x-1/4 w-[25vw] h-[25vw] bg-secondary/5 rounded-full blur-[80px] pointer-events-none" />
    </div>
  );
}
