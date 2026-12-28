from playwright.sync_api import sync_playwright
import subprocess,json,shutil,socket,threading,time,os
from PIL import Image, ImageChops
B='http://localhost:8899'; PW='Str0ng!Passw0rd#9'
subprocess.run(['php','seed.php'],check=True,capture_output=True); S=json.load(open('/tmp/seed.json'))
def q(c): return subprocess.run(['php','-r',"$_SERVER['HTTP_HOST']='localhost:8899';require '/tmp/wp/wp-load.php';"+c],capture_output=True,text=True).stdout
T='/tmp/wp/wp-content/themes/aurex-store'
def put(src): shutil.rmtree(T); shutil.copytree(src,T)
pid=q("$p=get_posts(['post_type'=>'product','numberposts'=>1]);echo $p[0]->ID;")
def shots(tag,pg):
    for n,u in [('home','/'),('shop','/shop/'),('product',f'/?p={pid}'),('cart',f'/cart/'),('checkout','/checkout/')]:
        for w in (375,1366):
            pg.set_viewport_size({'width':w,'height':900})
            if n=='cart': pg.goto(B+f'/?add-to-cart={pid}'); 
            pg.goto(B+u); pg.wait_for_load_state('networkidle'); pg.wait_for_timeout(800)
            pg.screenshot(path=f'/tmp/r-{tag}-{n}-{w}.png',full_page=True,animations='disabled')
with sync_playwright() as p:
    br=p.chromium.launch()
    for tag,src in (('old','/home/claude/aurex/orig/aurex-store'),('new','/home/claude/aurex/aurex-store')):
        put(src); c=br.new_context(reduced_motion='reduce'); shots(tag,c.new_page()); c.close()
    for n in ('home','shop','product','cart','checkout'):
        for w in (375,1366):
            a=Image.open(f'/tmp/r-old-{n}-{w}.png').convert('RGB'); b=Image.open(f'/tmp/r-new-{n}-{w}.png').convert('RGB')
            d=ImageChops.difference(a,b).getbbox() if a.size==b.size else 'size %s %s'%(a.size,b.size)
            print('regression',n,w,'identical' if d is None else d)
    # mobile order number
    c=br.new_context(viewport={'width':375,'height':800}); pg=c.new_page(); pg.goto(B+'/my-account/'); pg.fill('#username','alice'); pg.fill('#password',PW)
    with pg.expect_navigation(): pg.click('button[name=login]')
    pg.goto(B+'/my-account/orders/'); print('mobile order number visible', pg.is_visible(f"text=#{S['alice']['order']}"))
    pg.screenshot(path='/tmp/ord.png')
    # admin email test screen
    c=br.new_context(); pg=c.new_page(); pg.goto(B+'/wp-login.php'); pg.fill('#user_login','admin'); pg.fill('#user_pass','AdminPass!234')
    with pg.expect_navigation(): pg.click('#wp-submit')
    pg.goto(B+'/wp-admin/tools.php?page=aurex-email-test')
    with pg.expect_navigation(): pg.click('#submit')
    print('email test screen', 'server accepted' in pg.inner_text('body'))
    pg.goto(B+'/wp-admin/admin.php?page=wc-settings&tab=account'); print('admin still shows saved generate-password setting:', q("echo get_option('woocommerce_registration_generate_password');"))
    br.close()
# customer cannot open the admin test screen
