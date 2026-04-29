import React, { useState } from "react";
import { motion } from "motion/react";
import { Mail, Phone, MapPin, Send, Instagram, Twitter, Linkedin, Facebook, CheckCircle } from "lucide-react";

export default function Contact() {
  const [isSubmitted, setIsSubmitted] = useState(false);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitted(true);
    setTimeout(() => setIsSubmitted(false), 5000);
  };

  return (
    <section id="contact" className="py-24 bg-light dark:bg-dark/50 transition-colors duration-300">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid lg:grid-cols-2 gap-16">
          <motion.div
            initial={{ opacity: 0, x: -30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
          >
            <h2 className="font-display text-4xl md:text-5xl font-bold text-dark dark:text-white mb-8 tracking-tight transition-colors">
              Let's Build Better <br /><span className="text-primary">Learning Together</span>
            </h2>
            <p className="text-lg text-dark/60 dark:text-white/60 mb-12 font-medium transition-colors">
              Have a publishing project or want to collaborate on institutional solutions? Reach out to our team of experts.
            </p>

            <div className="space-y-8">
              {[
                { icon: Mail, label: "Email", value: "hello@digitalbridge.pub" },
                { icon: Phone, label: "Phone", value: "+234 800 DIGITAL" },
                { icon: MapPin, label: "Studio", value: "Innovation District, Lagos, Nigeria" }
              ].map((item, i) => (
                <div key={i} className="flex items-start gap-4">
                  <div className="w-12 h-12 rounded-xl bg-white dark:bg-white/5 flex items-center justify-center text-primary shadow-sm border border-black/5 dark:border-white/5 transition-colors">
                    <item.icon className="w-5 h-5" />
                  </div>
                  <div>
                    <div className="text-[10px] font-bold uppercase tracking-[0.2em] text-gray dark:text-white/40 mb-1 transition-colors">{item.label}</div>
                    <div className="text-[17px] font-bold text-dark dark:text-white transition-colors">{item.value}</div>
                  </div>
                </div>
              ))}
            </div>

            <div className="mt-12 flex gap-4">
               {[Instagram, Twitter, Linkedin, Facebook].map((Icon, i) => (
                 <a key={i} href="#" className="w-12 h-12 rounded-xl bg-dark dark:bg-white text-white dark:text-dark flex items-center justify-center hover:bg-primary dark:hover:bg-primary dark:hover:text-white transition-colors">
                   <Icon className="w-5 h-5" />
                 </a>
               ))}
            </div>
          </motion.div>

          <motion.div
            initial={{ opacity: 0, x: 30 }}
            whileInView={{ opacity: 1, x: 0 }}
            viewport={{ once: true }}
            className="bg-white dark:bg-white/5 p-10 rounded-[3rem] shadow-2xl border border-black/5 dark:border-white/5 relative overflow-hidden"
          >
            {isSubmitted ? (
              <motion.div 
                initial={{ opacity: 0, scale: 0.9 }}
                animate={{ opacity: 1, scale: 1 }}
                className="h-full flex flex-col items-center justify-center text-center py-20"
              >
                <div className="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center text-primary mb-6">
                  <CheckCircle className="w-10 h-10" />
                </div>
                <h3 className="text-2xl font-bold text-dark dark:text-white mb-2 transition-colors">Message Sent!</h3>
                <p className="text-gray dark:text-white/60 font-medium transition-colors">Thank you for reaching out. Our team will get back to you within 24 hours.</p>
                <button onClick={() => setIsSubmitted(false)} className="mt-8 text-sm font-bold text-primary underline">Send another message</button>
              </motion.div>
            ) : (
              <form onSubmit={handleSubmit} className="space-y-6">
                <div className="grid sm:grid-cols-2 gap-6">
                  <div>
                    <label className="block text-[11px] font-bold text-dark dark:text-white/60 uppercase tracking-wider mb-2 transition-colors">Full Name</label>
                    <input required type="text" className="w-full bg-light dark:bg-white/5 border border-black/5 dark:border-white/5 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-primary outline-none transition-all dark:text-white" placeholder="John Doe" />
                  </div>
                  <div>
                    <label className="block text-[11px] font-bold text-dark dark:text-white/60 uppercase tracking-wider mb-2 transition-colors">Email Address</label>
                    <input required type="email" className="w-full bg-light dark:bg-white/5 border border-black/5 dark:border-white/5 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-primary outline-none transition-all dark:text-white" placeholder="john@example.com" />
                  </div>
                </div>
                
                <div>
                  <label className="block text-[11px] font-bold text-dark dark:text-white/60 uppercase tracking-wider mb-2 transition-colors">Subject</label>
                  <select className="w-full bg-light dark:bg-white/5 border border-black/5 dark:border-white/5 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-primary outline-none transition-all appearance-none dark:text-white">
                    <option>Partnership Inquiry</option>
                    <option>Book Publishing</option>
                    <option>Digital Solutions</option>
                    <option>Consulting</option>
                  </select>
                </div>

                <div>
                  <label className="block text-[11px] font-bold text-dark dark:text-white/60 uppercase tracking-wider mb-2 transition-colors">Message</label>
                  <textarea required rows={4} className="w-full bg-light dark:bg-white/5 border border-black/5 dark:border-white/5 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-primary outline-none transition-all dark:text-white" placeholder="Tell us about your project..."></textarea>
                </div>

                <button type="submit" className="w-full bg-dark dark:bg-white text-white dark:text-dark py-5 rounded-2xl font-bold flex items-center justify-center gap-3 hover:bg-primary dark:hover:bg-primary dark:hover:text-white transition-all shadow-xl hover:shadow-primary/20">
                  Send Message
                  <Send className="w-5 h-5" />
                </button>
              </form>
            )}
          </motion.div>
        </div>
      </div>
    </section>
  );
}
