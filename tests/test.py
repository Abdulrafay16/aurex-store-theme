from playwright.sync_api import sync_playwright
import json,subprocess,re,html
B='http://localhost:8899'; PW='Str0ng!Passw0rd#9'
subprocess.run(['php','/home/claude/aurex/scripts/seed.php'],check=True,capture_output=True)
S=json.load(open('/tmp/seed.json')); res=[]; errs=[]
def ok(name,cond,info=''): res.append((bool(cond),name,info)); print('PASS' if cond else 'FAIL',name,'' if cond else info)
def nav(pg,sel):
    with pg.expect_navigation(): pg.click(sel)
    pg.wait_for_load_state()
def q(code): return subprocess.run(['php','-r',"$_SERVER['HTTP_HOST']='localhost:8899';require '/tmp/wp/wp-load.php';"+code],capture_output=True,text=True).stdout
with sync_playwright() as p:
    br=p.chromium.launch()
    def new(js=True):
        c=br.new_context(java_script_enabled=js); pg=c.new_page()
        pg.on('pageerror',lambda e:errs.append(str(e)))
        pg.on('console',lambda m: errs.append(m.text+' '+pg.url) if m.type=='error' else None)
        return c,pg
    text=lambda pg:pg.inner_text('body')
    logged=lambda pg:'logged-in' in pg.get_attribute('body','class').split()
    acct=B+'/my-account/'
    def register(pg,email,pw,nojs=False):
        pg.goto(acct); pg.fill('#reg_email',email); pg.fill('#reg_password',pw)
        if not nojs:
            pg.wait_for_timeout(600)
        with pg.expect_navigation():
            pg.evaluate("()=>{const f=document.querySelector('form.register');const h=document.createElement('input');h.type='hidden';h.name='register';h.value='Register';f.appendChild(h);HTMLFormElement.prototype.submit.call(f)}")
        pg.wait_for_load_state()
    c,pg=new(); pg.goto(acct); ok('Registration shows password field',pg.query_selector('#reg_password'))
    ok('Password show/hide toggle present',pg.query_selector('form.register .show-password-input'))
    pg.fill('#reg_password',PW); pg.click('form.register .show-password-input'); ok('Toggle reveals password',pg.get_attribute('#reg_password','type')=='text')
    pg.click('form.register .show-password-input'); ok('Toggle hides password',pg.get_attribute('#reg_password','type')=='password')
    pg.fill('#reg_password',''); pg.type('#reg_password','123'); pg.wait_for_timeout(600); ok('Weak password disables button (browser)',pg.is_disabled('button[name=register]'))
    register(pg,'weak@example.test','abc12'); ok('Weak password rejected (server)',not logged(pg) and 'at least 8' in text(pg),text(pg)[:600])
    register(pg,'',''); ok('Empty registration rejected',not logged(pg) and pg.query_selector('.woocommerce-error'))
    register(pg,'not-an-email',PW); ok('Invalid email rejected',not logged(pg) and 'valid email' in text(pg))
    register(pg,'alice@example.test',PW); ok('Existing email rejected',not logged(pg) and 'already registered' in text(pg),text(pg)[:600])
    register(pg,'carol@example.test',PW); ok('Valid registration logs in on My Account',logged(pg) and pg.url.startswith(acct),pg.url)
    ok('New user exists with customer role only',q("$u=get_user_by('email','carol@example.test');echo $u?implode(',',$u->roles):'none';")=='customer')
    ok('No temporary-password warning',"temporary password" not in text(pg))
    mail=open('/tmp/mail.log').read(); ok('New-account email handed to wp_mail (captured, not delivered)','carol@example.test' in mail)
    ok('Email does not contain the password',PW not in mail)
    nav(pg,'.woocommerce-MyAccount-navigation-link--customer-logout a'); ok('Logout',not logged(pg))
    def login(pg,u,pw,remember=False):
        pg.goto(acct); pg.fill('#username',u); pg.fill('#password',pw)
        if remember: pg.check('#rememberme')
        pg.evaluate("()=>document.querySelector('form.login').noValidate=true"); nav(pg,'button[name=login]')
    login(pg,'carol@example.test',PW); ok('Re-login by email',logged(pg))
    c,pg=new(); login(pg,'alice','wrong-password'); ok('Wrong password rejected',not logged(pg) and pg.query_selector('.woocommerce-error'))
    login(pg,'nobody@example.test',PW); ok('Unknown account rejected',not logged(pg) and pg.query_selector('.woocommerce-error'))
    login(pg,'',''); ok('Empty login rejected',not logged(pg) and pg.query_selector('.woocommerce-error'))
    login(pg,'alice',PW,True); ok('Login by username',logged(pg))
    ck=[x for x in c.cookies() if x['name'].startswith('wordpress_logged_in')]; ok('Remember me sets persistent cookie',ck and ck[0]['expires']>0)
    A,Bo=S['alice']['order'],S['bob']['order']
    pg.goto(acct+'orders/'); t=text(pg); ok('Order history lists own order',f'#{A}' in t); ok('Order history hides other customer order',f'#{Bo}' not in t)
    pg.goto(acct+f'view-order/{A}/'); ok('Own order details with status',str(A) in text(pg) and 'Processing' in text(pg))
    pg.goto(acct+f'view-order/{Bo}/'); ok('Other customer order blocked','Invalid order' in text(pg) and 'bob@example.test' not in pg.content())
    pg.goto(acct+'edit-address/billing/')
    for k,v in dict(first_name='Alice',last_name='Khan',address_1='22 New Street',city='Lahore',postcode='54000',phone='03001234567',email='alice@example.test').items(): pg.fill(f'#billing_{k}',v)
    pg.select_option('#billing_country','PK',force=True); pg.wait_for_timeout(500)
    if pg.query_selector('select#billing_state'): pg.select_option('#billing_state',index=1,force=True)
    nav(pg,'button[name=save_address]')
    ok('Billing address saved',q(f"echo get_user_meta({S['alice']['id']},'billing_address_1',true);")=='22 New Street',text(pg)[:500])
    pg.goto(acct+'edit-account/'); pg.fill('#account_first_name','Alicia'); pg.fill('#account_last_name','Khan'); nav(pg,'button[name=save_account_details]')
    ok('Account details saved',q(f"echo get_user_meta({S['alice']['id']},'first_name',true);")=='Alicia')
    pg.goto(acct+'edit-account/'); pg.fill('#password_current',PW); pg.fill('#password_1','Ch@nged!Passw0rd#7'); pg.fill('#password_2','Ch@nged!Passw0rd#7'); pg.wait_for_timeout(600); nav(pg,'button[name=save_account_details]')
    c3,p3=new(); login(p3,'alice','Ch@nged!Passw0rd#7'); ok('Password changed in Account details works for login',logged(p3))
    q(f"wp_set_password('{PW}',{S['alice']['id']});")
    c,pg=new()
    def track(oid,email):
        pg.goto(B+'/track-order/'); pg.fill('#orderid',str(oid)); pg.fill('#order_email',email)
        pg.evaluate("()=>document.querySelector('form.track_order').noValidate=true"); nav(pg,'button[name=track]'); return text(pg)
    G=S['guest']['order']
    t=track(G,'guest@example.test'); ok('Guest order tracked with matching email','processing' in t.lower() and str(G) in t,t[:400])
    t=track(G,'alice@example.test'); ok('Guest order refused with wrong email',pg.query_selector('.woocommerce-error') and 'was placed' not in t)
    t=track(A,'alice@example.test'); ok('Account order asks logged-out visitor to log in','log in to your account' in t and 'was placed' not in t)
    t=track(A,'bob@example.test'); ok('Account order refused with wrong email',pg.query_selector('.woocommerce-error') and 'was placed' not in t)
    c2,p2=new(); login(p2,'alice',PW); p2.goto(B+'/track-order/'); p2.fill('#orderid',str(A)); p2.fill('#order_email','alice@example.test'); nav(p2,'button[name=track]'); ok('Logged-in customer tracks own order','processing' in text(p2).lower() and str(A) in text(p2))
    track(999999,'alice@example.test'); ok('Unknown order number refused',pg.query_selector('.woocommerce-error'))
    # password reset
    open('/tmp/mail.log','w').close()
    pg.goto(acct); pg.click('.lost_password a'); pg.fill('#user_login','bob@example.test'); nav(pg,'form.lost_reset_password button[type=submit]')
    ok('Reset request shows confirmation','reset email has been sent' in text(pg),text(pg)[:400])
    m=[json.loads(l) for l in open('/tmp/mail.log')]
    link=None
    for x in m:
        g=re.search(r'href="([^"]*lost-password[^"]*key=[^"]*)"',x['message'])
        if g: link=html.unescape(g.group(1))
    ok('Reset email generated with key link (captured)',link)
    pg.goto(link); ok('Reset link opens new-password form',pg.query_selector('#password_1'))
    pg.fill('#password_1','An0ther!Passw0rd#1'); pg.fill('#password_2','Different!Passw0rd#2'); pg.wait_for_timeout(600)
    nav(pg,'form.lost_reset_password button[type=submit]'); ok('Mismatched confirmation rejected','do not match' in text(pg),text(pg)[:400])
    pg.goto(link); pg.fill('#password_1','An0ther!Passw0rd#1'); pg.fill('#password_2','An0ther!Passw0rd#1'); pg.wait_for_timeout(600)
    nav(pg,'form.lost_reset_password button[type=submit]')
    login(pg,'bob@example.test','An0ther!Passw0rd#1'); ok('Login with new password',logged(pg))
    c,pg=new(); pg.goto(link); ok('Used reset key rejected',not pg.query_selector('#password_1') and 'invalid' in text(pg).lower(),text(pg)[:400])
    pg.goto(acct+'lost-password/?show-reset-form=true'); ok('Reset form without key not offered',not pg.query_selector('#password_1'))
    # expired token
    c,pg=new(); pg.goto(acct); pg.evaluate("()=>document.querySelector('#woocommerce-register-nonce').value='stale'")
    pg.fill('#reg_email','stale@example.test'); pg.fill('#reg_password',PW); pg.wait_for_timeout(300); register(pg,'stale@example.test',PW) if False else None
    with pg.expect_navigation(): pg.evaluate("()=>{const f=document.querySelector('form.register');const h=document.createElement('input');h.type='hidden';h.name='register';h.value='Register';f.appendChild(h);HTMLFormElement.prototype.submit.call(f)}")
    pg.wait_for_load_state()
    ok('Expired form shows a message and creates nothing','had expired' in text(pg) and q("echo email_exists('stale@example.test')?'y':'n';")=='n')
    c,pg=new(False); register(pg,'nojs@example.test',PW,True); ok('Registration works without JavaScript',logged(pg))
    br.close()
ok('No browser console / JS errors',not errs,errs[:5])
json.dump(res,open('/tmp/results.json','w'))
print(sum(r[0] for r in res),'/',len(res))
