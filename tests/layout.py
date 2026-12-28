from playwright.sync_api import sync_playwright
import json,subprocess
B='http://localhost:8899'; PW='Str0ng!Passw0rd#9'
subprocess.run(['php','seed.php'],check=True,capture_output=True); S=json.load(open('/tmp/seed.json'))
W=[320,360,375,390,414,430,768,1024,1280,1366,1440,1920]
A=S['alice']['order']
out=[]; errs=[]
CHECK='''()=>{const vw=document.documentElement.clientWidth, bad=[];
const root=document.querySelector('main')||document.body;
for(const e of root.querySelectorAll('*')){const r=e.getBoundingClientRect(),s=getComputedStyle(e);
 if(!r.width||!r.height||s.visibility==='hidden'||e.closest('.screen-reader-text,.select2-hidden-accessible,[aria-hidden=true]')||s.position==='absolute'&&r.width<=1)continue;
 if(r.right>vw+1||r.left<-1)bad.push('outside:'+e.tagName+'.'+e.className);
 if(e.matches('input.input-text,form .button')&&r.height<44&&!e.closest('table'))bad.push('small:'+e.tagName+'#'+e.id);}
const c=[...document.querySelectorAll('#customer_login > div')].map(e=>e.getBoundingClientRect());
let pair=null; if(c.length===2) pair=(Math.abs(c[0].y-c[1].y)<2&&Math.abs(c[0].width-c[1].width)<2)?'side-by-side equal':(c[1].y>c[0].bottom&&Math.abs(c[0].x-c[1].x)<2&&Math.abs(c[0].width-c[1].width)<2)?'stacked equal':'BROKEN';
const ct=document.querySelector('.woocommerce-MyAccount-content');
const h=document.querySelector('header'),t=document.querySelector('.aurex-entry__header,.aurex-page__head');
return {bad:[...new Set(bad)].slice(0,6),pair,content:ct?Math.round(ct.getBoundingClientRect().width):null,overlap:!!(h&&t&&t.getBoundingClientRect().top<h.getBoundingClientRect().bottom-1),sw:document.documentElement.scrollWidth-vw}}'''
with sync_playwright() as p:
    br=p.chromium.launch()
    def ctx():
        c=br.new_context(); pg=c.new_page(); pg.on('pageerror',lambda e:errs.append(str(e))); pg.on('console',lambda m: errs.append(m.text) if m.type=='error' else None); return c,pg
    c,guest=ctx(); c2,user=ctx()
    user.goto(B+'/my-account/'); user.fill('#username','alice'); user.fill('#password',PW)
    with user.expect_navigation(): user.click('button[name=login]')
    pages=[(guest,'login-register','/my-account/'),(guest,'lost','/my-account/lost-password/'),(guest,'track','/track-order/'),
     (user,'dashboard','/my-account/'),(user,'orders','/my-account/orders/'),(user,'view',f'/my-account/view-order/{A}/'),(user,'downloads','/my-account/downloads/'),(user,'addresses','/my-account/edit-address/'),(user,'billing','/my-account/edit-address/billing/'),(user,'details','/my-account/edit-account/')]
    for pg,n,u in pages:
        for w in W:
            pg.set_viewport_size({'width':w,'height':800}); pg.goto(B+u); pg.wait_for_load_state('networkidle')
            r=pg.evaluate(CHECK); r.update(page=n,w=w); out.append(r)
            if w in (320,375,768,1024,1366): pg.screenshot(path=f'/tmp/new-{n}-{w}.png',full_page=True)
    # errors visible + keyboard-height viewport
    guest.set_viewport_size({'width':360,'height':380}); guest.goto(B+'/my-account/'); guest.focus('#reg_password'); guest.screenshot(path='/tmp/kb.png')
    br.close()
bad=[r for r in out if r['bad'] or r['pair']=='BROKEN' or r['overlap'] or r['sw']>0]
for r in bad: print(r)
print(len(out),'checks,',len(bad),'with problems; errors',errs[:3])
for w in W: print(w,[r['pair'] for r in out if r['page']=='login-register' and r['w']==w],[r['content'] for r in out if r['page']=='dashboard' and r['w']==w])
json.dump(out,open('/tmp/layout.json','w'))
