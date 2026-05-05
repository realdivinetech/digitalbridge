var DBThemeToggle=function(){'use strict';function safeGetStorage(key){try{return localStorage.getItem(key);}catch(e){return null;}}function safeSetStorage(key,value){try{localStorage.setItem(key,value);}catch(e){}}function getPreferredTheme(){var stored=safeGetStorage('db-theme');if(stored==='light'||stored==='dark')return stored;if(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches)return'dark';return'light';}function setTheme(theme){document.documentElement.classList.remove('light','dark');document.documentElement.classList.add(theme);safeSetStorage('db-theme',theme);document.querySelectorAll('.theme-icon-sun').forEach(function(el){if(el)el.style.display=theme==='dark'?'block':'none';});document.querySelectorAll('.theme-icon-moon').forEach(function(el){if(el)el.style.display=theme==='dark'?'none':'block';});}function init(){
        var darkModeEnabled = document.body.getAttribute('data-dark-mode-enabled') === 'true';
        if (!darkModeEnabled) {
            setTheme('light');
            return;
        }

        var currentTheme = getPreferredTheme();
        setTheme(currentTheme);
        var btns = document.querySelectorAll('.db-navbar__theme-btn, .db-navbar__theme-btn--mobile');
        btns.forEach(function(btn){
            if(btn)btn.addEventListener('click',function(){
                var newTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
                setTheme(newTheme);
            });
        });
        if(window.matchMedia){
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change',function(e){
                if(!safeGetStorage('db-theme')){setTheme(e.matches?'dark':'light');}
            });
        }
    }return{init:init};}();
if(typeof window!=='undefined'){window.DBThemeToggle=DBThemeToggle;}
