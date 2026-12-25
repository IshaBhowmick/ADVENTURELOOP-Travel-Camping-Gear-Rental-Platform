<?php


include __DIR__.'/../adventureloop_db/db.php';include __DIR__.'/../adventureloop_db/functions.php';
$tomorrow=date('Y-m-d',strtotime('+1 day'));
$sql="SELECT DISTINCT u.email,u.name,b.booking_code,bi.end_date,p.name AS product_name
FROM booking_items bi JOIN bookings b ON b.id=bi.booking_id JOIN users u ON u.id=b.user_id
JOIN products p ON p.id=bi.product_id
WHERE b.payment_status='paid' AND b.booking_status='confirmed' AND bi.end_date=?";
$s=mysqli_prepare($conn,$sql);mysqli_stmt_bind_param($s,'s',$tomorrow);mysqli_stmt_execute($s);$result=mysqli_stmt_get_result($s);$groups=[];while($r=mysqli_fetch_assoc($result))$groups[$r['email']][]=$r;mysqli_stmt_close($s);
foreach($groups as $email=>$items){$name=$items[0]['name'];$list='';foreach($items as $i)$list.='<li>'.e($i['product_name']).' – return by '.e($i['end_date']).'</li>';
send_mail($email,'ADVENTURELOOP return reminder','<p>Hi '.e($name).',</p><p>Your rental return is due tomorrow:</p><ul>'.$list.'</ul><p>Thank you for renting with ADVENTURELOOP.</p>');}
echo 'Reminders sent: '.count($groups);
