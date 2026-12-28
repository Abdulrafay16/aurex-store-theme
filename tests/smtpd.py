# Minimal local SMTP server WITHOUT TLS, to exercise the theme's configuration path.
import socket,sys
s=socket.socket(); s.setsockopt(socket.SOL_SOCKET,socket.SO_REUSEADDR,1); s.bind(('127.0.0.1',2525)); s.listen(); s.settimeout(40)
c,_=s.accept(); f=c.makefile('rwb'); log=[]
def say(x): f.write(x.encode()+b'\r\n'); f.flush()
say('220 local')
while True:
    l=f.readline().decode().strip()
    if not l: break
    u=l.upper(); log.append(u.split()[0])
    if u.startswith('EHLO'): say('250-local'); say('250 AUTH LOGIN')
    elif u.startswith('STARTTLS'): say('454 no tls')
    elif u.startswith('AUTH'): say('535 no'); 
    elif u.startswith('QUIT'): say('221 bye'); break
    else: say('250 ok')
open('/tmp/smtp.log','w').write(' '.join(log))
