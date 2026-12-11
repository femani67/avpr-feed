import cv2,numpy as np,sys
sys.path.insert(0,'/home/claude/mock'); import book
S=book.S; C='/home/claude/books/covers/'
out=book.bg()
sh=np.zeros((S//4,S//4),np.float32); cv2.ellipse(sh,(S//8,int(S*0.80/4)),(int(S*0.36/4),12),0,0,360,1,-1); sh=cv2.GaussianBlur(sh,(0,0),18); sh=cv2.resize(sh,(S,S))*0.3
out=out*(1-sh[...,None])+np.array([79,26,15],np.float32)*sh[...,None]
order=[(5,-330,-40,4),(4,-165,-20,4),(3,0,0,4),(2,165,20,4),(1,300,50,30)]
for v,dx,dy,ph in order:
    c,a=book.render(C+f'Vol{v}-cover.jpg',C+f'Vol{v}-sample1.jpg',C+f'Vol{v}-sample2.jpg',None,phi_c=ph,phi_p=max(2,ph*0.4),ry=-14,layer=True)
    sc=0.74; M=np.float32([[sc,0,(1-sc)*S/2+dx],[0,sc,(1-sc)*S/2+dy+40]])
    c=cv2.warpAffine(c,M,(S,S)); a=cv2.warpAffine(a,M,(S,S))[...,None]
    out=out*(1-a)+c*a
img=cv2.resize(np.clip(out,0,255).astype(np.uint8),(1200,1200),interpolation=cv2.INTER_AREA)
cv2.imwrite('/home/claude/mock/bundle.jpg',img,[cv2.IMWRITE_JPEG_QUALITY,90])
