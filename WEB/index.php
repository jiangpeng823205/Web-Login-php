<?php 
    require_once"database.php";
?>
<html>
<head>
      <meta  charset=UTF-8">
    <title>角色简介</title>
    <link href="table.css" rel="stylesheet">
</head>
<body>
    <table class="table">
        <thead>
        <tr>
            <th>角色名称</th>
            <th>角色年龄</th>
            <th>角色人数</th>
            <th>角色备注</th>
            <th>操作</th>
        </tr>
        </thead>
        <tbody>
    
 
        <?php
        $sql="select * from `Product` ";
        $result=$conn->query($sql);
        ?>
        <?php
            while($row=$result->fetch_assoc()){
                
            
        ?>
        <tr>
               <td><?php echo $row["pname"];?></td>
            <td><?php echo $row["price"];?></td>
            <td><?php echo $row["pcount"];?></td>
            <td><?php echo $row["remark"];?></td>
            <td>
                <a href="edit.php?id=<?php echo $row["id"]?>">编辑</a>
                <a href="del.php?id=<?php echo $row["id"]?>">删除</a>
            </td>
        </tr>
        <?php
        }
        ?>
        </tbody>
    </table>
    <div class="text-center" style="width:200px;margin:0px auto;">
        <a href="add.html">添加新角色</a><br>
        <a href="main.html">返回首页</a>
    </div>
    
</body>
</html>