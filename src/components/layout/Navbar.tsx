import { motion } from "motion/react";
import { Menu, X, Sun, Moon } from "lucide-react";
import { useState, useEffect } from "react";
import { Link, useLocation } from "react-router-dom";
import { useTheme } from "../../context/ThemeContext";

export default function Navbar() {
  const [isOpen, setIsOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const location = useLocation();
  const { theme, toggleTheme } = useTheme();

  useEffect(() => {
    const handleScroll = () => {
      setScrolled(window.scrollY > 20);
    };
    window.addEventListener("scroll", handleScroll, { passive: true });
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  const navItems = [
    { name: "Home", path: "/" },
    { name: "Services", path: "/services" },
    { name: "About", path: "/about" },
    { name: "Resources", path: "/resources" },
    { name: "Insights", path: "/insights" },
    { name: "Contact", path: "/contact" },
  ];

  return (
    <nav className="fixed top-0 left-0 w-full z-50 pt-6 sm:pt-8 transition-all duration-500">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className={`rounded-[2.5rem] sm:rounded-[3rem] pl-8 sm:pl-10 pr-6 sm:pr-10 h-16 sm:h-24 flex justify-between items-center transition-all duration-700 ${
          scrolled 
            ? "glass-card shadow-2xl bg-white/90 dark:bg-dark/80 backdrop-blur-xl border-white/20 dark:border-white/5" 
            : "bg-transparent border-transparent shadow-none"
        }`}>
          <Link to="/" className="flex items-center gap-3 sm:gap-4 group">
            <div className="w-9 h-9 sm:w-12 sm:h-12 bg-primary rounded-[1rem] sm:rounded-[1.2rem] flex items-center justify-center font-black text-white text-base sm:text-2xl shadow-xl shadow-primary/20 group-hover:rotate-12 transition-all duration-500">
              DB
            </div>
            <span className="font-display font-bold text-lg sm:text-2xl tracking-tighter text-dark dark:text-white transition-colors">
              Digital <span className="text-primary italic">Bridge</span>
            </span>
          </Link>

          {/* Desktop Nav */}
          <div className="hidden lg:flex items-center gap-6 xl:gap-8">
            <div className="flex items-center gap-0.5 xl:gap-1">
              {navItems.map((item) => (
                <Link
                  key={item.name}
                  to={item.path}
                  className={`text-[10px] xl:text-[11px] font-mono font-bold uppercase tracking-[0.2em] xl:tracking-[0.25em] py-2.5 px-3 xl:px-4 rounded-2xl transition-all duration-300 hover:text-primary ${
                    location.pathname === item.path 
                      ? "text-primary bg-primary/10" 
                      : "text-dark/50 dark:text-white/30 hover:bg-black/5 dark:hover:bg-white/5"
                  }`}
                >
                  {item.name}
                </Link>
              ))}
            </div>

            <div className="w-px h-8 bg-dark/5 dark:bg-white/10" />

            <div className="flex items-center gap-4 xl:gap-5">
              <button 
                onClick={toggleTheme}
                className="p-3 rounded-2xl bg-white/40 dark:bg-white/5 border border-white/40 dark:border-white/10 hover:bg-primary/20 text-dark dark:text-white transition-all shadow-sm active:scale-90"
                aria-label="Toggle theme"
              >
                {theme === "light" ? <Moon className="w-5 h-5" /> : <Sun className="w-5 h-5" />}
              </button>
              <Link to="/contact" className="pill-button px-6 xl:px-8 py-3 xl:py-3.5 bg-dark dark:bg-white text-white dark:text-dark text-[10px] xl:text-[11px] uppercase tracking-[0.2em] xl:tracking-[0.25em] hover:scale-105 transition-all shadow-2xl shadow-black/20 dark:shadow-white/5">
                Get Started
              </Link>
            </div>
          </div>

          {/* Mobile Toggle */}
          <div className="lg:hidden flex items-center gap-3">
            <button 
              onClick={toggleTheme}
              className="p-2.5 text-dark dark:text-white hover:bg-dark/5 dark:hover:bg-white/5 rounded-2xl transition-colors border border-black/5 dark:border-white/5"
            >
              {theme === "light" ? <Moon className="w-5 h-5" /> : <Sun className="w-5 h-5" />}
            </button>
            <button 
              onClick={() => setIsOpen(!isOpen)} 
              className="text-dark dark:text-white p-2.5 bg-primary/10 rounded-2xl hover:bg-primary/20 transition-colors"
            >
              {isOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
            </button>
          </div>
        </div>
      </div>

      {/* Mobile Menu */}
      <motion.div
        initial={false}
        animate={isOpen ? { height: "auto", opacity: 1, y: 0 } : { height: 0, opacity: 0, y: -20 }}
        className="lg:hidden overflow-hidden mt-4 mx-4"
      >
        <div className="glass-card rounded-[2.5rem] p-6 space-y-1">
          {navItems.map((item) => (
            <Link
              key={item.name}
              to={item.path}
              className={`block px-5 py-4 text-[12px] font-mono font-bold uppercase tracking-widest rounded-2xl transition-all ${
                location.pathname === item.path 
                  ? "text-primary bg-primary/10" 
                  : "text-dark/70 dark:text-white/40 hover:text-primary hover:bg-black/5 dark:hover:bg-white/5"
              }`}
              onClick={() => setIsOpen(false)}
            >
              {item.name}
            </Link>
          ))}
          <div className="pt-4 px-3">
            <Link 
              to="/contact" 
              onClick={() => setIsOpen(false)}
              className="pill-button w-full bg-primary text-white flex items-center justify-center text-[12px] uppercase tracking-widest shadow-2xl shadow-primary/40"
            >
              Partner
            </Link>
          </div>
        </div>
      </motion.div>
    </nav>
  );
}
