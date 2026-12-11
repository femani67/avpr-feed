import cv2,numpy as np,sys
sys.path.insert(0,'/home/claude/mock'); import book
def run(src,out,rect):
    im=cv2.imread(src); H,W=im.shape[:2]
    mask=np.zeros((H,W),np.uint8); bgd=np.zeros((1,65),np.float64); fgd=np.zeros((1,65),np.float64)
    x0,y0,x1,y1=[int(v) for v in (rect[0]*W,rect[1]*H,rect[2]*W,rect[3]*H)]
    small=cv2.resize(im,(W//2,H//2)); m2=np.zeros(small.shape[:2],np.uint8)
    cv2.grabCut(small,m2,(x0//2,y0//2,(x1-x0)//2,(y1-y0)//2),bgd,fgd,6,cv2.GC_INIT_WITH_RECT)
    fg=np.where((m2==1)|(m2==3),1,0).astype(np.uint8)
    # keep largest component, fill holes
    n,lab,st,_=cv2.connectedComponentsWithStats(fg); k=1+np.argmax(st[1:,4]); fg=(lab==k).astype(np.uint8)
    cnts,_=cv2.findContours(fg,cv2.RETR_EXTERNAL,cv2.CHAIN_APPROX_SIMPLE); fg2=np.zeros_like(fg); cv2.drawContours(fg2,cnts,-1,1,-1)
    a=cv2.resize(fg2.astype(np.float32),(W,H)); a=cv2.GaussianBlur(a,(0,0),1.6)
    # cool down warm cast on object
    obj=im.astype(np.float32); obj[...,0]*=1.05; obj[...,2]*=0.97; obj=np.clip(obj,0,255)
    S=1200
    # place on square canvas
    sc=min(S*0.86/W*1.0, S*0.88/H); nw,nh=int(W*sc),int(H*sc)
    obj=cv2.resize(obj,(nw,nh),interpolation=cv2.INTER_AREA); a=cv2.resize(a,(nw,nh))[...,None]
    bk=book.bg(); bk=cv2.resize(bk,(S,S))
    ox=(S-nw)//2; oy=(S-nh)//2+10
    ys,xs=np.where(a[...,0]>0.5); bottom=oy+ys.max(); left=ox+xs.min(); right=ox+xs.max()
    sh=np.zeros((S,S),np.float32); cv2.ellipse(sh,((left+right)//2,bottom-6),((right-left)//2+10,22),0,0,360,1,-1); sh=cv2.GaussianBlur(sh,(0,0),20)*0.38
    bk=bk*(1-sh[...,None])+np.array([79,26,15],np.float32)*sh[...,None]
    reg=bk[oy:oy+nh,ox:ox+nw]; bk[oy:oy+nh,ox:ox+nw]=reg*(1-a)+obj*a
    cv2.imwrite(out,np.clip(bk,0,255).astype(np.uint8),[cv2.IMWRITE_JPEG_QUALITY,90])
r={'calendar-tir-front':(0.08,0.05,0.92,0.95),'calendar-aban':(0.06,0.04,0.97,0.96),'calendar-azar':(0.06,0.04,0.97,0.96)}
for k,v in r.items(): run(f'/home/claude/shopimg/{k}.jpg',f'/home/claude/mock/{k}.jpg',v)
