import { Link } from "react-router-dom";

export default function Footer() {
  const navItems = [
    { name: "Home", path: "/" },
    { name: "Services", path: "/services" },
    { name: "About", path: "/about" },
    { name: "Resources", path: "/resources" },
    { name: "Insights", path: "/insights" },
    { name: "Contact", path: "/contact" },
  ];

  return (
    <footer className="bg-dark text-white pt-24 pb-12 border-t border-white/5 font-sans transition-colors duration-300">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-20">
          <div className="col-span-1 lg:col-span-1">
            <Link to="/" className="flex items-center gap-2 mb-6">
              <div className="w-8 h-8 bg-primary rounded flex items-center justify-center font-black text-white text-[10px]">
                DB
              </div>
              <span className="font-display font-bold text-xl tracking-tight">
                Digital <span className="text-primary italic">Bridge</span>
              </span>
            </Link>
            <p className="text-white/50 text-sm leading-relaxed mb-8 font-medium">
              A specialized innovation hub within the Afrinoverse Ecosystem. Bridging the gap through digital literacy, master skills, and collaborative knowledge sharing.
            </p>
          </div>

          <div>
            <h4 className="font-display font-bold mb-6 text-white uppercase tracking-widest text-[10px]">Navigation</h4>
            <ul className="space-y-4">
              {navItems.map(item => (
                <li key={item.name}>
                  <Link to={item.path} className="text-white/50 hover:text-primary transition-colors text-sm font-medium">
                    {item.name}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="font-display font-bold mb-6 text-white uppercase tracking-widest text-[10px]">Solutions</h4>
            <ul className="space-y-4">
              {['Digital Literacy', 'Content Innovation', 'Knowledge Hubs', 'Skill Mastery'].map(item => (
                <li key={item}>
                  <Link to="/services" className="text-white/50 hover:text-primary transition-colors text-sm font-medium">
                    {item}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div>
            <h4 className="font-display font-bold mb-6 text-white uppercase tracking-widest text-[10px]">Newsletter</h4>
            <p className="text-white/50 text-[11px] mb-6 font-medium">Stay updated with our latest insights and publishing news.</p>
            <div className="flex gap-2">
              <input type="email" placeholder="Email" className="bg-white/5 border border-white/10 rounded-xl px-4 py-3 flex-1 text-sm outline-none focus:ring-1 focus:ring-primary transition-all" />
              <button className="bg-primary px-6 py-3 rounded-xl text-xs font-bold hover:brightness-110 transition-all shadow-lg shadow-primary/10">
                Join
              </button>
            </div>
          </div>
        </div>

        <div className="pt-12 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6 text-center md:text-left">
          <p className="text-white/30 text-[11px] font-medium tracking-[0.2em] uppercase">
            © 2026 DIGITAL BRIDGE HUB. A SUBSECTION OF AFRINOVERSE.
          </p>
          <div className="flex gap-8">
            <Link to="#" className="text-white/30 hover:text-white transition-colors text-[10px] font-bold uppercase tracking-widest">Privacy</Link>
            <Link to="#" className="text-white/30 hover:text-white transition-colors text-[10px] font-bold uppercase tracking-widest">Terms</Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
