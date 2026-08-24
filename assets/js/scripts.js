window.addEventListener("DOMContentLoaded", () => {
    
    let headerMenuItemsWrapper = document.querySelector('#spa-menu ul.spa-menu');
    let headerMenuItems = headerMenuItemsWrapper?.querySelectorAll('.wp-block-navigation-item a');
    const persistent_asset_ids = ['admin-bar', 'spa-scripts', 'spa-styles'];
    let isLoading = false;
    
    if(!headerMenuItemsWrapper) return;
    
    function showLoader() {
        
        isLoading = true
        
        let outerDiv = document.createElement('div')
        outerDiv.classList.add('loader')
        
        let innerDiv = document.createElement('div')
        
        outerDiv.appendChild(innerDiv)
        document.body.appendChild(outerDiv);
    }
    
    function getContentContainer() {
        return document.querySelector('#spa-content');
    }
    
    function isPersistent(tag) {
        if(!tag.id) return false
        return persistent_asset_ids.some(id=> tag.id.toLowerCase().trim().indexOf(id) !== -1)
    }
    
    function updateDocumentTitle(title) {
        if (typeof title === "string" && title.trim() !== "") {
            document.title = title;
        }
    }
    
    function changeActiveMenuItem(url) {
        
        headerMenuItemsWrapper.querySelector('.current-menu-item')?.classList.remove('current-menu-item');
        
        let newItem = [...headerMenuItems].find(item=> item.href === url)
        if(!newItem) return
        
        let listItem = newItem.closest('li');
        if(!listItem) return;
        
        listItem.classList.add('current-menu-item')
    }
    
    function shouldIgnoreLink(link) {
        
        if(!link) return true;
        let href = link.getAttribute('href');
        if(!href) return true;
        if(href.startsWith('#')) return true;
        if(href.startsWith('mailto:')) return true;
        if(href.startsWith('tel:')) return true;
        if(link.target === '_blank') return true;
        if(link.hasAttribute('download')) return true;
        if(link.hasAttribute('data-no-spa')) return true;
        
        const url = new URL(href, window.location.origin)
        if(url.origin !== window.location.origin) return true
        
        if (url.pathname.includes("/wp-admin") || url.pathname.includes("/wp-login.php") || url.pathname.includes("/feed")) return true; 
        
        return false;
    }
    
    function updateBodyClass(classArr) {
        if(!Array.isArray(classArr)) return;
        
        document.body.className = '';
        
        classArr.forEach(className => {
            document.body.classList.add(className);
        })
    }
    
    function parseTagHtml(tagHtml) {
        const template = document.createElement("template");
        template.innerHTML = tagHtml.trim();
        return template.content.firstElementChild;
    }
    
    function replaceContent(html) {
        const container = getContentContainer();
        if (!container) return;
        
        const template = document.createElement('template')
        template.innerHTML = html
        const newContent = template.content.querySelector('#spa-content');
        
        container.innerHTML = newContent.innerHTML;
    }
    
    function removeManagedAssets() {
        
        const documentScripts = document.querySelectorAll('script, style');

        documentScripts.forEach(script=> {
            if(!isPersistent(script) ) {
                script.remove();
            }
        })
    }
    
    function createExternalResourceTag(el, target, tagName = 'script') {
        return new Promise((resolve, reject) => {
            const newTag = document.createElement(tagName);

            [...el.attributes].forEach((attr) => {
                newTag.setAttribute(attr.name, attr.value);
            });

            if(tagName === 'script') newTag.async = false
            
            newTag.onload = () => resolve();
            newTag.onerror = () => reject(new Error(`Failed to load new resource : ${el.id || el.src || el.href}`));

            target.appendChild(newTag);
        });
    }
    
    function createInlineResourceTag(el, target, tagName = "script") {
        const newTag = document.createElement(tagName);
        
        [...el.attributes].forEach(attr=> {
            newTag.setAttribute(attr.name, attr.value);
        })
        
        newTag.textContent = el.textContent;
        target.appendChild(newTag);
    }
    
    async function injectStyles(tags, target = document.head) {
        if (!Array.isArray(tags)) return;
        let tasks = [];

        for(const tagHtml of tags) {
            const el = parseTagHtml(tagHtml);

            if(!el) continue;
            if(el.tagName !== "LINK" && el.tagName !== "STYLE") continue;
            if(isPersistent(el)) continue;

            if (el.getAttribute("href")) tasks.push(createExternalResourceTag(el, target, "link"))
            else if(el.tagName === "STYLE") createInlineResourceTag(el, target, "style")
        }
        
        await Promise.all(tasks);
    }
    
    async function injectExternalScripts(tags, target = document.body) {
        if (!Array.isArray(tags)) return;
        let tasks = [];
    
        for (const tagHtml of tags) {
            const el = parseTagHtml(tagHtml);
            if (!el || el.tagName !== "SCRIPT") continue;
            if(isPersistent(el)) continue;

            if (el.getAttribute("src")) tasks.push(createExternalResourceTag(el, target));
        }
        
        await Promise.all(tasks)
    }
    
    async function injectInlineScripts(tags, target = document.body) {
        if (!Array.isArray(tags)) return;
    
        for (const tagHtml of tags) {
            const el = parseTagHtml(tagHtml);
            if (!el || el.tagName !== "SCRIPT") continue;
            if(isPersistent(el)) continue;

            if (!el.getAttribute("src")) createInlineResourceTag(el, target);
        }
    }
    
    async function applyResponse(data, push = true, url = window.location.href) {
        replaceContent(data.content || "");
        updateDocumentTitle(data.title || "");
        updateBodyClass(data.body_class || []);
        
        removeManagedAssets()

        await injectStyles(data.style_tags || []); 
        await injectExternalScripts(data.script_tags || []);
        
        injectInlineScripts(data.script_tags || []);
    
        if (push) {
            history.pushState({ url }, "", url);
        }
    
        window.scrollTo({ top: 0, behavior: "auto" });

        document.dispatchEvent(
            new CustomEvent("spa:page-loaded", {
                detail: {
                    url,
                    status: data.status || 200,
                },
            })
        );
    }

    async function navigate(url, push = true) {
        
        if(!url) return;

        const container = getContentContainer();
        if (!container) {
            window.location.href = url;
            return;
        }

        if(isLoading) return;
        
        changeActiveMenuItem(url);
            
        showLoader()
        
        try {
            
            const res = await fetch(url, {
                headers: {
                  "X-Requested-With": "XMLHttpRequest"
                },
                credentials: "same-origin"
            });

            const contentType = res.headers.get('content-type') || '';
            if(!contentType.includes('application/json') || res.status >= 500 || !res.ok) {
                window.location.href = url;
                return;
            }
            
            const data = await res.json()
            await applyResponse(data, push, url);
        } catch (err) {
            console.log(err)
            // window.location.href = url
            alert("something failed! please try again");
        } finally {
            document.querySelector('.loader')?.remove()
            isLoading = false;
        }
    }
    
    headerMenuItems.forEach(item=> item.addEventListener('click', e=> {
        
        if(shouldIgnoreLink(item)) return;
        
        e.preventDefault();
        const url = item.href
        
        navigate(url);
    }))
    
    window.addEventListener('popstate', ()=> {
        navigate(window.location.href, false)
    })
})