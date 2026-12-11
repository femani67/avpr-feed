import cv2, numpy as np, math, sys
S=1600
def bg():
    y=np.linspace(0,1,S)[:,None]
    top=np.array([251,247,244],np.float32); bot=np.array([245,232,227],np.float32)  # BGR of #F4F7FB -> #E3E8F5
    img=(top*(1-y[...,None])+bot*y[...,None])*np.ones((S,S,1),np.float32)
    yy,xx=np.mgrid[0:S,0:S].astype(np.float32)
    def glow(cx,cy,r,col,a):
        d=np.sqrt((xx-cx)**2+(yy-cy)**2)/r; m=np.clip(1-d,0,1)**2*a
        return m[...,None],np.array(col,np.float32)
    for cx,cy,r,col,a in [(260,220,900,(184,55,26),.16),(1380,1420,900,(184,175,47),.2),(1450,260,600,(184,55,26),.05)]:
        m,c=glow(cx,cy,r,col,a); img=img*(1-m)+c*m
    return img
def P(pts,ry,rx,cx,cy,f=2600):
    out=[]
    for x,y,z in pts:
        # rotate y
        X=x*math.cos(ry)+z*math.sin(ry); Z=-x*math.sin(ry)+z*math.cos(ry); Y=y
        Y2=Y*math.cos(rx)-Z*math.sin(rx); Z2=Y*math.sin(rx)+Z*math.cos(rx)
        s=f/(f+Z2); out.append((cx+X*s, cy+Y2*s))
    return np.float32(out)
def paste(canvas,alpha,tex,dst,shade=1.0,hard=False):
    h,w=tex.shape[:2]; src=np.float32([[0,0],[w,0],[w,h],[0,h]])
    M=cv2.getPerspectiveTransform(src,dst)
    t=cv2.warpPerspective(tex,M,(S,S),flags=cv2.INTER_LINEAR,borderMode=cv2.BORDER_REPLICATE)
    m=cv2.warpPerspective(np.ones((h,w),np.float32),M,(S,S),flags=cv2.INTER_LINEAR)
    if np.isscalar(shade): t=t*shade
    else: t=t*shade[...,None]
    if hard: m=(m>0.5).astype(np.float32)
    m=m[...,None]; canvas[:]=canvas*(1-m)+t*m; alpha[:]=np.maximum(alpha,m[...,0])
def grad_tex(w,h,c0,c1,horiz=True):
    a=np.linspace(0,1,w if horiz else h)
    g=(np.array(c0,np.float32)[None]*(1-a[:,None])+np.array(c1,np.float32)[None]*a[:,None])
    return np.repeat(g[None],h,0) if horiz else np.repeat(g[:,None],w,1)
def edges_tex(w,h,base=(246,246,248)):
    t=np.ones((h,w,3),np.float32)*np.array(base,np.float32)
    rng=np.random.default_rng(1)
    for i in range(0,w,2):
        t[:,i]*=0.9+0.08*rng.random()
    return t
def render(cover_path,page_path,page2_path,out,phi_c=40,phi_p=15,ry=-14,rx=-6,layer=False):
    cov=cv2.imread(cover_path).astype(np.float32); pg=cv2.imread(page_path).astype(np.float32); pgr2=None
    w,h,t=700,990,50
    ry=math.radians(ry); rx=math.radians(rx)
    cx,cy=S/2+10,S/2-40
    # shift so book centered: coordinates relative to book center
    ox,oy,oz=-w/2,-h/2,-t/2
    def pt(x,y,z): return (x+ox,y+oy,z+oz)
    canvas=bg() if not layer else np.zeros((S,S,3),np.float32); alpha=np.zeros((S,S),np.float32)
    # shadow
    sh=np.zeros((S//4,S//4),np.float32)
    cv2.ellipse(sh,(int(cx/4),int((cy+h*0.62)/4)),(int(w*0.55/4),int(40/4)),0,0,360,1,-1)
    sh=cv2.GaussianBlur(sh,(0,0),18); sh=cv2.resize(sh,(S,S))*0.32
    if not layer: canvas=canvas*(1-sh[...,None])+np.array([79,26,15],np.float32)*sh[...,None]
    dark=cov[5:40,5:40].reshape(-1,3).mean(0)*0.55
    # back cover
    back=np.ones((h,w,3),np.float32)*dark
    paste(canvas,alpha,back,P([pt(-4,-4,t),pt(w+4,-4,t),pt(w+4,h+4,t),pt(-4,h+4,t)],ry,rx,cx,cy))
    # page block: front face (white) at z=3, fore-edge face (x=4 plane), top face
    i=8
    paste(canvas,alpha,edges_tex(200,h-2*i),P([pt(i,i,4),pt(i,i,t-4),pt(i,h-i,t-4),pt(i,h-i,4)],ry,rx,cx,cy),0.95)
    paste(canvas,alpha,edges_tex(w,60).transpose(1,0,2)[:60].copy() if False else np.ones((40,w,3),np.float32)*240,P([pt(i,i,4),pt(w-2,i,4),pt(w-2,i,t-4),pt(i,i,t-4)],ry,rx,cx,cy),1.0)
    blank=np.ones((h,w,3),np.float32)*246
    paste(canvas,alpha,blank,P([pt(i,i,4),pt(w-2,i,4),pt(w-2,h-i,4),pt(i,h-i,4)],ry,rx,cx,cy),0.97)
    # inner page with curl (strips), hinged at spine x=w,z=3
    N=60; pgr=cv2.GaussianBlur(cv2.resize(pg,(w-2*i,h-2*i)),(0,0),1.6); pgr2=cv2.GaussianBlur(cv2.resize(cv2.imread(page2_path).astype(np.float32),(w-2*i,h-2*i)),(0,0),1.6)
    pgr=pgr*0.85+255*0.15; pgr2=pgr2*0.85+255*0.15
    def page_pos(u,ang,curl):
        a=math.radians(ang*(1-curl+curl*u**1.7))
        L=(w-2*i)*u
        return (w-2) - L*math.cos(a), 3 - L*math.sin(a)
    for ang,curl,tex,sh0 in [(phi_p,0.6,pgr,0.8),(phi_p+11,0.8,pgr2,0.86)]:
      for k in range(N):
        u0=k/N; u1=(k+1)/N
        W=tex.shape[1]; e=3.0/W
        ua=max(0,u0-e); ub=min(1,u1+e)
        x0,z0=page_pos(ua,ang,curl); x1,z1=page_pos(ub,ang,curl)
        sx0=int(round(W*(1-ub))); sx1=int(round(W*(1-ua)))
        strip=tex[:,sx0:max(sx0+2,sx1)]
        dst=P([pt(x1,i,z1),pt(x0,i,z0),pt(x0,h-i,z0),pt(x1,h-i,z1)],ry,rx,cx,cy)
        shade=sh0+(1-sh0)*(u0**0.6)
        paste(canvas,alpha,strip,dst,shade,hard=True)
    # front cover hinged at spine x=w, z=0, opened by phi_c
    a=math.radians(phi_c)
    def cpos(L,zoff=0): return w - L*math.cos(a) - zoff*math.sin(a), -L*math.sin(a)+zoff*math.cos(a)
    xa,za=cpos(w+4); xb,zb=cpos(0)
    # cover thickness at fore edge
    xc,zc=cpos(w+4,-5)
    edge=np.ones((h+8,12,3),np.float32)*dark*1.2
    paste(canvas,alpha,edge,P([pt(xc,-4,zc),pt(xa,-4,za),pt(xa,h+4,za),pt(xc,h+4,zc)],ry,rx,cx,cy))
    q=P([pt(xa,-4,za),pt(xb,-4,zb),pt(xb,h+4,zb),pt(xa,h+4,za)],ry,rx,cx,cy)
    sm=np.zeros((S,S),np.float32); cv2.fillConvexPoly(sm,np.int32(q+np.float32([-26,14])),1.0)
    sm=cv2.GaussianBlur(sm,(0,0),22)*0.42
    canvas=canvas*(1-sm[...,None]*(alpha[...,None]>0 if layer else 1))
    covr=cv2.resize(cov,(w+4,h+8))
    # gloss: light sweep
    gl=np.linspace(1.08,0.94,covr.shape[1])[None,:,None]
    covr=np.clip(covr*gl,0,255)
    paste(canvas,alpha,covr,P([pt(xa,-4,za-0.5),pt(xb,-4,zb-0.5),pt(xb,h+4,zb-0.5),pt(xa,h+4,za-0.5)],ry,rx,cx,cy))
    # spine hinge highlight line
    if layer: return canvas,alpha
    out_img=np.clip(canvas,0,255).astype(np.uint8)
    out_img=cv2.resize(out_img,(1200,1200),interpolation=cv2.INTER_AREA)
    cv2.imwrite(out,out_img,[cv2.IMWRITE_JPEG_QUALITY,90])
if __name__=='__main__':
    render(sys.argv[1],sys.argv[2],sys.argv[3],sys.argv[4])
