import React from 'react'
import'./App.css';
import { FaFacebook , FaInstagram , FaLinkedin  ,FaWhatsapp ,FaBell  } from "react-icons/fa";
import logo from './assets/logo.png';
import logo2 from './assets/logo2.png';
import bell from './assets/bell.png';
import hero from './assets/hero.png';
import bigbook from './assets/bigbook.png';
import ehyaa from './assets/ehyaa.png';
import background from './assets/background.png';

export default function App() {
  return (

<div className="home-cntainer">
<nav className="navbar">
  
  <div className="logo-section">
      <img src={logo} alt="احياء" className="main-logo" />
      <div className='bell'><FaBell/></div>
        </div>

  <ul className="nav-links">
    <li>الصفحة الرئيسية</li>
    <li>الكتب</li>
    <li>الفعاليات</li>
    <li>دور النشر</li>
    <li>خريطة المعرض</li>
  </ul>

  
  <div className="nav-left">
    <div className="search-icon"></div>
    <button className="login-button">تسجيل الدخول</button>
    <button className="search-button">بحث</button>
  </div>

</nav>



<div className="hearo-section">
  <div className="hero-content">
<img  className='hero-title'    src={ehyaa} alt="ehyaa" />
<img   className='.hero-book'   src={bigbook} alt="book" />

</div>
</div>





<div className="card-section">










<div className="line">

<div className="features-section">

<div className="featurs-card">


<div className="card-headr">
  <span></span>
  <h3>خريطة المعرض</h3>
</div>

<div className="class-budy">
  <p> استكشف المعرض وحدد وجهتك بدقة</p>
    <button className='card-btn'> عرض المزيد</button>
</div>
</div>
</div>




<div className="features-section">

<div className="featurs-card">


<div className="card-headr">
  <span></span>
  <h3>ابحث عن كتابك</h3>
</div>

<div className="class-budy">
  <p>ابحث عن كل ما تفضل من كتب أو كتاب أو دور نشر</p>
    <button className='card-btn'> عرض المزيد</button>
</div>
</div>
</div>
  
</div>












<div className="line">

<div className="features-section">

<div className="featurs-card">


<div className="card-headr">
  <span></span>
  <h3>كتب قد تعجبك</h3>
</div>

<div className="class-budy">
  <p> اكتشف قائمة مخصصة من الكتب التي تلامس اهتماماتك</p>
    <button className='card-btn'> عرض المزيد</button>
</div>
</div>
</div>




<div className="features-section">

<div className="featurs-card">


<div className="card-headr">
  <span></span>
  <h3>الأنشطة الثقافية</h3>
</div>

<div className="class-budy">
  <p> تصفح جدول الندوات واحجز مقعدك في فعاليتك المفضلة</p>
    <button className='card-btn'> عرض المزيد</button>
</div>
</div>
</div>
  
</div>










<div className="line">

<div className="features-section">

<div className="featurs-card">


<div className="card-headr">
  <span></span>
  <h3>دور النشر</h3>
</div>

<div className="class-budy">
  <p> تعرف على الناشرين المشاركين واستعرض أحدث اصداراتهم ومواقع أجنحتهم</p>
    <button className='card-btn'> عرض المزيد</button>
</div>
</div>
</div>




<div className="features-section">

<div className="featurs-card">


<div className="card-headr">
  <span></span>
  <h3>الملف الشخصي</h3>
</div>

<div className="class-budy">
  <p> نظم وقت زياراتك وتابع مواعيد الفعاليات التي حجزتها دون اي تعارض زمني</p>
    <button className='card-btn'> عرض المزيد</button>
</div>
</div>
</div>
  
</div>


</div>

<footer className='footer-section'>


 <div className="right-footer">
  <img  className='logo2' src={logo2} alt="" />
  <p>منصة ثقافية تسعى لإعادة نبض القراءة للمجتع،تجمع بين عراقة الحرف وحداثة العرض، لتكون جسراً يربط القارئ بعوالم المعرفة في قلب دمشق</p>

</div>

<div className="left-footer">
  <h2>تواصل معنا</h2>
  <p>العنوان:دمشق- مدينة المعارض القديمة</p>
  <p>البريد الإلكتروني</p>
  <a  className='ehyaa-link'>contact@ehyaa.com</a>


<div className='social-icons'> 
  <div className='social-icon'><FaFacebook/></div>
  <div className='social-icon'><FaInstagram/></div>
  <div className='social-icon'><FaLinkedin/></div>
  <div className='social-icon'><FaWhatsapp/></div>
  </div>


</div>

</footer>


  





</div>
  )
}


