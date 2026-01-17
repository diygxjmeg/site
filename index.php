<html> 
<head> 
<title> vip </title>
<meta http-equiv=\"Content-Type\" content=\"text/html; charset=cp-1251\">
</head> 
<body> 
<table border = 1 width = 100% height = 100% cellspacing = 0  cellpadding = 0 > 
    <tr height = 150> 
        <td colspan=3>
            <table border=0 cellspacing=0 cellpadding =0 width=100% height=100%>
                <tr> 
                    <td width=150><a href=./index.php><img src=./img/lampr.png width=150></a></td>  
                    <td align=center> <i> <b> <font size = 10> super mega vip </font> </b>  </i> </td> 
                    <td width=150></td> 
                </tr> 
            </table>
        </td>  
    </tr>
    <tr>
        <td width = 150 valign = top >  <font size = 5>  <b> <i>
             продажа <br />
            страховка <br /> </b> </i>   
<?php 
$razd=$_GET['razd'];
echo " <a href=./index.php?razd=toyota >toyta</a> <br />";
if($razd=='toyota'||$razd=='corolla'||$razd=='camry')
{
echo " <a href=./index.php?razd=corolla>-corolla</a> <br />
       <a href=./index.php?razd=camry>-camry</a> <br />";   
}   
echo "  <a href=./index.php?razd=mercedes>mercedes</a> <br />
<a href=./index.php?razd=bmw>bmw<br />";
if($razd=="bmw"||$razd=="bmw_x5"||$razd=="bmw_x6")
{
echo "<a href=./index.php?razd=bmw_x5>-bmw_x5</a> <br />
      <a href=./index.php?razd=bmw_x6>-bmw_x6</a> <br />  "; 
}  
echo "<a href=./index.php?razd=ford>ford<br />";
if($razd=="ford"|| $razd=="mustang")
{
echo "<a href=./index.php?razd=mustang>-Mustang</a> <br />";
}
echo "<a href=./index.php?razd=lamborgene>lamborgene</a> <br />";

if($razd=="lamborgene"|| $razd=="Lamborghini_Jalpa")
{    
echo "<a href=./index.php?razd=Lamborghini_Jalpa>-Lamborghini_Jalpa</a> <br />";   
}  


echo "<a href=./index.php?razd=5> площадь круга</a> <br />";

echo " </font> </td> 
<td align = center valign = top > ";
function bob($x,$y,$mas)
{

    for ($i=1;$i<5;$i++)
    {
        for ($j=1;$j<5;$j++)
        {
            if($mas[$j]>$mas[$j+1])
            {
                $z = $mas[$j];
                $mas[$j]=$mas[$j+1];
                $mas[$j+1]=$z;
            }
            echo "<br />";
            print_r($mas);
        }
    }
return($mas);
}


if($razd=='sort')
{
    function jxj($a,$b)
{
$p = 2*($a + $b);
return($p);
}
$a = $_GET['a'];
$b = $_GET['b'];
$p = jxj($a,$b);
echo "2*($a + $b)=$p <br/>";
     echo "сейчас будем сортировать<br />";
    $mas[1] = 5;
    $mas[2] = 2;
    $mas[3] = 7;
    $mas[4] = 6;
    $mas[5] = 3;
    print_r($mas);
 $mas=bob ($j,$j+1,$mas);
    echo "<br />";
   
}
elseif ($razd=="2" )
{
    echo "<form action=index.php?razd=sort>
    <input type=text name=a>
    <br><input type=text name=b>
    <br><input type=submit name=ok>
    <input type=file>
    <input type=radio>
    <input type=checkbox>
    <input type=reset>
    </form>";

    function S($p,$r)
    {
        $s = ($p * $r) + ($p * $r);
        return($s);
    }
    $p = $_GET['p'];
    $r = $_GET['r'];
    $s = S($p,$r);
    echo "($p * $r) + ($p * $r)= $s <br/>";
}
elseif ($razd == "5")

{
    function S($p,$r)
    {
        $s = ($p * $r*$r); 
        return($s);
    }
    $p = 3.14;
    $r = $_GET['r'];
    $s = S($p,$r);
if ($s>0) echo "($p * $r*$r)= $s"; 
   echo"<br/> <form action=index.php method=get name=5>
<input type=hidden name=razd value=5>
    <br>введите радиус окружнности: <input type=text name=r>
    <br><input type=submit name=ok>
    </form>";
}


if($razd=='bmw')
{
    echo "<img src=/img/bmw.jpg width=1000>";
}
elseif($razd=='mercedes')
{
 echo "<img src=/img/mercedes.jpg width=1000>";
}
elseif($razd=='toyota')
{
 echo "<img src=/img/toyta.jpg width=1000>";
}

elseif($razd=='bmw_x5')
{
 echo "<img src=/img/bmw_x5.jpg width=1000>";
}

elseif($razd=='bmw_x6')
{
 echo "<img src=/img/bmw_x6.jpg width=1000>";
}

elseif($razd=='corolla')
{
 echo "<img src=/img/corolla.png width=1000>";
}

elseif($razd=='mustang')
{
 echo "<img src=/img/mustang.jpg width=1000>";
}

elseif($razd=='camry')
{
 echo "<img src=/img/camry.jpg width=1000>";
}

elseif($razd=='ford')
{
 echo "<img src=/img/ford.jpg width=1000>";
}
elseif($razd=='lamborgene')
{
 echo "<img src=/img/lam.jpg width=1000>";
}
elseif($razd=='Lamborghini_Jalpa')
{
 echo "<img src=/img/Lamborghini_Jalpa.jpg width=1000>";
}
else
{
    echo "Всем привет!";
}

?>
        </td>
        <td width = 150  valign = top > <font size = 5>
        -- ура мы открылись!-- </font> <br /> 
    </td>
    </tr>
    <tr height  = 150> 
        <td colspan = 3 > <font style="background: linear-gradient(to right, red, blue);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent"> контакты</font> </td>
    </tr>
</table>
</body>
</html>	