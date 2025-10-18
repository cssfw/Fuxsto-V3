<?php 

include './sc.php';

?>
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
    <script src="/Ruaka/jump.js"></script>
    
    <script src="/mdui/js/mdui.min.js"></script>
    <script src="/Ruaka/res.js"></script>
    <script src="../Ruaka/tip.js"></script>
    
    <title>Fuxsto Host V3</title>
  </head>
  <body class="rk-jump-in mdui-theme-primary-blue mdui-theme-accent-blue mdui-drawer-body-right mdui-bottom-nav-fixed">

  <!-- 菜单对话框 
  <div class="mdui-dialog mdui-list" id="menu">
  <?php 

if ($_SESSION['admin'] == 1) {
echo '<a href="./admin.fx" class="mdui-list-item mdui-ripple">
    <i class="mdui-list-item-avatar mdui-icon material-icons mdui-color-blue mdui-text-color-white">device_hub</i>
    <div class="mdui-list-item-content">
      <div class="mdui-list-item-title">Admin</div>
      <div class="mdui-list-item-text">管理员后台</div>
    </div>
  </a>
  ';
  

if ($_SESSION['tip'] != 1) {
echo "<script>rk.tip('(◍•ᴗ•◍)','欢迎登陆:Admin',1);</script>";
$_SESSION['tip'] = 1;
}

}

?>
  <a href="/user" class="mdui-list-item mdui-ripple">
    <i class="mdui-list-item-avatar mdui-icon material-icons mdui-color-blue mdui-text-color-white">home</i>
    <div class="mdui-list-item-content">
      <div class="mdui-list-item-title">主页</div>
      <div class="mdui-list-item-text">梦开始的地方</div>
    </div>
  </a>
  
  
  <a href="./trade.fx" class="mdui-list-item mdui-ripple">
    <i class="mdui-list-item-avatar mdui-icon material-icons mdui-color-blue mdui-text-color-white">shopping_cart</i>
    <div class="mdui-list-item-content">
      <div class="mdui-list-item-title">产品中心</div>
      <div class="mdui-list-item-text">兑换产品</div>
    </div>
  </a>
<a href="./products.fx" class="mdui-list-item mdui-ripple">
    <i class="mdui-list-item-avatar mdui-icon material-icons mdui-color-blue mdui-text-color-white">cloud</i>
    <div class="mdui-list-item-content">
      <div class="mdui-list-item-title">我的业务</div>
      <div class="mdui-list-item-text">管理你的所有业务</div>
    </div>
  </a>
  
  <a href="./bi.fx" class="mdui-list-item mdui-ripple">
    <i class="mdui-list-item-avatar mdui-icon material-icons mdui-color-blue mdui-text-color-white">attach_money</i>
    <div class="mdui-list-item-content">
      <div class="mdui-list-item-title">货币中心</div>
      <div class="mdui-list-item-text">获取积分/Star</div>
    </div>
  </a>
  
  
  <a href="./ticket.fx" class="mdui-list-item mdui-ripple">
    <i class="mdui-list-item-avatar mdui-icon material-icons mdui-color-blue mdui-text-color-white">help</i>
    <div class="mdui-list-item-content">
      <div class="mdui-list-item-title">支持工单</div>
      <div class="mdui-list-item-text">享受你的服务</div>
    </div>
  </a>
  <br>
  
  
  </div>

    
    <div style="z-index:100" class="rk-to mdui-shadow-2 mdui-toolbar mdui-appbar-fixed">
  <a mdui-dialog="{target: '#menu',history:false}" class="mdui-btn mdui-btn-icon">
    <i class="mdui-icon material-icons">menu</i>
  </a>
  <span class="mdui-typo-title">Fuxsto Host</span>
  <div class="mdui-toolbar-spacer"> </div>

 <div id="rk-form-load" class="rk-a-hidden mdui-spinner mdui-spinner-colorful"></div>
  
<img width="35px" class="mdui-img-circle" src="https://q1.qlogo.cn/g?b=qq&nk=<?=$user?>&s=640" />

 </div></div>
 -->
<br>
        <div class="mdui-container">
 <!--
 <script>
 mdui.snackbar({
  message: '最新活动:领5000积分',
  buttonText: '看看',
  onClick: function(){
  window.location.href = "https://host.fuxsto.cn/user/bilibili.fx";
  },
  onButtonClick: function(){
  window.location.href = "https://host.fuxsto.cn/user/bilibili.fx";
  },
  onClose: function(){
  }
});
</script> 
-->
