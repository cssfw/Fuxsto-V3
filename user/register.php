<!doctype html>
<html lang="zh-cn">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <meta name="renderer" content="webkit">

    <!-- MDUI CSS -->
    <link rel="stylesheet" href="/mdui/css/mdui.min.css">
    
    <link rel="stylesheet" href="../Ruaka/tip.css">
    <link rel="stylesheet" href="../Ruaka/Ruaka.ui.css">
    
    <!-- MDUI JavaScript -->
    <script src="/mdui/js/mdui.min.js"></script>
    <script src="/Ruaka/res.js"></script>
    <script src="../Ruaka/tip.js"></script>
    <script src="/Ruaka/jump.js"></script>
    
    <title>Fuxsto Host V3</title>
  </head>
  <body class="rk-jump-in mdui-theme-primary-blue mdui-theme-accent-blue mdui-drawer-body-right">
    
    <form action="./new.fx" method="POST">
    <div class="mdui-container rk-mid">

    
    
    <div class="mdui-card">
  <div class="mdui-card-media">
    <img src="https://api.fuxsto.cn/img.php"/>
    <div class="mdui-card-media-covered mdui-card-media-covered-gradient">
      <div class="mdui-card-primary">
        <div class="mdui-card-primary-title">注册</div>
        <div class="mdui-card-primary-subtitle">正在注册中</div>
      </div>
    </div>
  </div>
  <div class="mdui-card-content">
  <div class="rk-in-gray-bg mdui-textfield mdui-textfield-floating-label">
  <div class="rk-in-la">
  <label style="" class="mdui-textfield-label">QQ</label>
  </div>
  
  <input class="rk-in-la mdui-textfield-input" name="user" type="number" />
</div>
<br>
<div class="rk-in-gray-bg mdui-textfield mdui-textfield-floating-label">
  <div class="rk-in-la">
  <label style="" class="mdui-textfield-label">密码</label>
  </div>
  <input class="rk-in-la mdui-textfield-input" name="pass" type="password" />
</div>
<br>
<a mdui-dialog="{target: '#cap',history: false}" style="margin-bottom: 15px;" class="mdui-float-right mdui-hoverable mdui-text-color-blue-a200 mdui-btn mdui-color-theme-accent mdui-ripple"><div class="mdui-ripple-wave mdui-ripple-wave-fill" style="width: 121.166px; height: 121.166px; margin-top: -60.5828px; margin-left: -60.5828px; left: 47.0689px; top: 17.3311px; transform: translate3d(10.7781px, 0.668884px, 0px) scale(1.01);"></div>
    <i class="mdui-icon mdui-icon-left material-icons">assistant_photo</i> 立即注册
    </a>
    </div>
  </div>
</div>
  <div class="mdui-dialog" id="cap">
    
     <div class="mdui-card">
  <div class="mdui-card-media">
    <img src="./cap.fx"/>
    <div class="mdui-card-media-covered mdui-card-media-covered-gradient">
    </div>
  </div>
  <div class="mdui-card-content">
  <div class="rk-in-gray-bg mdui-textfield mdui-textfield-floating-label">
  <div class="rk-in-la">
  <label style="" class="mdui-textfield-label">请输入验证码</label>
  </div>
  <input class="rk-in-la mdui-textfield-input" name="cap" type="txt" />
</div>
<br>
<div id="rk-form-load" class="rk-a-hidden mdui-spinner mdui-spinner-colorful"></div>

<button style="margin-bottom: 15px;" class="mdui-float-right mdui-hoverable mdui-text-color-blue-a200 mdui-btn mdui-color-theme-accent mdui-ripple" type="submit"><div class="mdui-ripple-wave mdui-ripple-wave-fill" style="width: 121.166px; height: 121.166px; margin-top: -60.5828px; margin-left: -60.5828px; left: 47.0689px; top: 17.3311px; transform: translate3d(10.7781px, 0.668884px, 0px) scale(1.01);"></div>
    <i class="mdui-icon mdui-icon-left material-icons">assistant_photo</i> 立即验证
    </button>
    
    </div>
  </div>
       </div>
  
    </div>
    
    
    
   </form>
  </body>
</html>


