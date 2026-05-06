<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

  <title>Alumni Information and Graduation Data Monitoring System</title>
  <script src="https://www.google.com/recaptcha/api.js?onload=onRecaptchaLoad&render=explicit" async defer></script>

  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="explore.css">
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="restrict.css"> 
  <link rel="stylesheet" href="profile.css">
  <link rel="stylesheet" href="create.css">
  <link rel="stylesheet" href="myprofile.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="insights.css">
  <link rel="stylesheet" href="community.css">
  <link rel="stylesheet" href="mobile.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* AUTH MODAL (LOGIN/REGISTER) */
.auth-modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.55);
  display:none;
  align-items:center;
  justify-content:center;
  z-index:99999;
  padding:18px;
}
.auth-modal.show{ display:flex; }

.auth-box{
  width:min(520px,96vw);
  max-height:88vh;
  overflow:auto;
  background:#fff;
  border-radius:14px;
  box-shadow:0 30px 80px rgba(0,0,0,.35);
  position:relative;
  animation:authPop .18s ease-out;
}
@keyframes authPop{
  from{ transform:translateY(10px); opacity:0; }
  to{ transform:translateY(0); opacity:1; }
}

.auth-close{
  position:sticky;
  top:0;
  float:right;
  width:42px;
  height:42px;
  border:none;
  background:transparent;
  font-size:28px;
  cursor:pointer;
  color:#175515;
  margin:8px 10px 0 0;
}

.auth-content{ padding:0 16px 16px 16px; }

#authModalContent .profile-container,
#authModalContent .create-account-container{
  width:100% !important;
  min-height:auto !important;
  height:auto !important;
  margin:0 !important;
}

body.modal-open{ overflow:hidden; }

/*  REGISTER CONSENT MODAL */
.register-consent-modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.55);
  display:none;
  align-items:center;
  justify-content:center;
  z-index:100000;
  padding:18px;
}
.register-consent-modal.show{ display:flex; }

.register-consent-box{
  width:min(640px,96vw);
  max-height:88vh;
  overflow:auto;
  background:#fff;
  border-radius:16px;
  box-shadow:0 30px 80px rgba(0,0,0,.35);
  padding:22px;
}

.register-consent-box h3{
  margin:0 0 12px 0;
  color:#175515;
}

.register-consent-content{
  font-size:14px;
  line-height:1.7;
  color:#2d2d2d;
}

.register-consent-content p{
  margin:0 0 12px 0;
}

.register-consent-check{
  display:flex;
  align-items:flex-start;
  gap:10px;
  margin-top:14px;
  font-size:14px;
  line-height:1.5;
}

.register-consent-check input{
  margin-top:3px;
}

.register-consent-actions{
  display:flex;
  justify-content:flex-end;
  gap:10px;
  margin-top:18px;
  flex-wrap:wrap;
}

.header-notification{
  position:relative;
  display:flex;
  align-items:center;
  margin-left:12px;
}

.notif-bell-btn{
  position:relative;
  width:42px;
  height:42px;
  border:none;
  border-radius:50%;
  background:#ffffff;
  color:#175515;
  cursor:pointer;
  box-shadow:0 4px 14px rgba(0,0,0,.10);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  transition:.2s ease;
}

.notif-bell-btn:hover{
  background:#f4faf4;
  transform:translateY(-1px);
}

.notif-badge{
  position:absolute;
  top:-4px;
  right:-2px;
  min-width:19px;
  height:19px;
  padding:0 5px;
  border-radius:999px;
  background:#d62828;
  color:#fff;
  font-size:11px;
  font-weight:700;
  display:flex;
  align-items:center;
  justify-content:center;
  border:2px solid #fff;
}

.notif-dropdown{
  position:absolute;
  top:52px;
  right:0;
  width:340px;
  max-height:420px;
  background:#fff;
  border-radius:16px;
  box-shadow:0 18px 45px rgba(0,0,0,.18);
  border:1px solid #e5ece5;
  overflow:hidden;
  z-index:99999;
}

.notif-dropdown-head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:14px 15px;
  border-bottom:1px solid #edf1ed;
  background:#f8fbf8;
}

.notif-dropdown-head h4{
  margin:0;
  color:#175515;
  font-size:15px;
}

.notif-dropdown-head button{
  border:none;
  background:transparent;
  color:#175515;
  font-size:12px;
  font-weight:700;
  cursor:pointer;
}

.notif-list{
  max-height:350px;
  overflow:auto;
}

.notif-item{
  padding:12px 14px;
  border-bottom:1px solid #f0f2f0;
  display:flex;
  gap:10px;
  align-items:flex-start;
}

.notif-item:last-child{
  border-bottom:none;
}

.notif-icon{
  width:34px;
  height:34px;
  border-radius:50%;
  background:#eef7ee;
  color:#175515;
  display:flex;
  align-items:center;
  justify-content:center;
  flex-shrink:0;
  font-size:14px;
}

.notif-content{
  flex:1;
  min-width:0;
}

.notif-title{
  font-size:13px;
  font-weight:700;
  color:#1f2a1f;
  margin-bottom:4px;
  line-height:1.4;
}

.notif-time{
  font-size:11px;
  color:#7a857a;
}

.notif-empty{
  padding:18px 14px;
  text-align:center;
  color:#7a857a;
  font-size:13px;
}

@media (max-width: 768px){
  .notif-dropdown{
    width:min(92vw, 340px);
    right:-10px;
  }
}

.profile-edit-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  padding:10px 18px;
  min-height:42px;
  min-width:150px;
  border:none;
  border-radius:10px;
  background:linear-gradient(135deg, #175515, #038014);
  color:#ffffff;
  font-size:14px;
  font-weight:700;
  letter-spacing:.3px;
  cursor:pointer;
  box-shadow:0 8px 18px rgba(23,85,21,0.20);
  transition:all .2s ease;
  white-space:nowrap;
}

.profile-edit-btn i,
.profile-edit-btn span{
  pointer-events:none;
}

.profile-edit-btn:hover{
  transform:translateY(-1px);
  box-shadow:0 12px 24px rgba(23,85,21,0.25);
  background:linear-gradient(135deg, #1b6419, #04961a);
}
.notif-hint{
  position:absolute;
  top:50px;
  right:-10px;
  background:#ffffff;
  color:#175515;
  border:1px solid #dfe9df;
  border-radius:12px;
  padding:8px 10px;
  font-size:12px;
  font-weight:700;
  white-space:nowrap;
  box-shadow:0 10px 24px rgba(0,0,0,.14);
  z-index:100000;
  animation:notifFloat .25s ease;
}

.notif-hint::before{
  content:"";
  position:absolute;
  top:-6px;
  right:20px;
  width:12px;
  height:12px;
  background:#ffffff;
  border-left:1px solid #dfe9df;
  border-top:1px solid #dfe9df;
  transform:rotate(45deg);
}

@keyframes notifFloat{
  from{
    opacity:0;
    transform:translateY(-6px);
  }
  to{
    opacity:1;
    transform:translateY(0);
  }
}

.locked-action-buttons{
  margin-top:18px;
  display:flex;
  gap:12px;
  flex-wrap:wrap;
}

.locked-action-btn{
  border:none;
  border-radius:10px;
  padding:11px 18px;
  font-size:13px;
  font-weight:700;
  cursor:pointer;
  transition:all .2s ease;
  min-width:150px;
  box-shadow:0 8px 18px rgba(0,0,0,.08);
}

.locked-action-primary{
  background:linear-gradient(135deg, #175515, #038014);
  color:#fff;
}

.locked-action-primary:hover{
  transform:translateY(-1px);
  box-shadow:0 12px 22px rgba(23,85,21,.18);
}

.locked-action-secondary{
  background:#f3f4f6;
  color:#374151;
  border:1px solid #d1d5db;
}

.locked-action-secondary:hover{
  background:#e5e7eb;
  transform:translateY(-1px);
}

@media (max-width: 600px){
  .locked-action-buttons{
    flex-direction:column;
  }

  .locked-action-btn{
    width:100%;
    min-width:unset;
  }
}

/* =========================
   EXPLORE ALUMNI UPGRADE
========================= */
.alumni-section{
  width:100%;
  padding:18px 20px 24px;
  box-sizing:border-box;
}

.alumni-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:16px;
  flex-wrap:wrap;
  margin-bottom:16px;
  background:#fff;
  border:1px solid #e2ebe2;
  border-radius:18px;
  padding:14px 16px;
  box-shadow:0 8px 22px rgba(0,0,0,0.05);
}

.alumni-results{
  font-size:14px;
  font-weight:600;
  color:#4f5b4f;
}

.alumni-controls{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  align-items:center;
}

.search-box{
  display:flex;
  align-items:center;
  overflow:hidden;
  background:#fff;
  border:1px solid #d8e2d8;
  border-radius:999px;
  min-width:280px;
  box-shadow:0 4px 12px rgba(0,0,0,0.04);
}

.search-box input{
  border:none;
  outline:none;
  padding:11px 14px;
  width:100%;
  font-size:13px;
  background:transparent;
}

.search-box button{
  width:46px;
  height:42px;
  border:none;
  background:#175515;
  color:#fff;
  cursor:pointer;
  font-size:14px;
}

.batch-filter,
.program-filter,
.sort-filter{
  border:1px solid #d8e2d8;
  background:#fff;
  border-radius:999px;
  padding:10px 14px;
  font-size:13px;
  color:#233123;
  outline:none;
  min-width:140px;
  box-shadow:0 4px 12px rgba(0,0,0,0.04);
}

/* SAME SIZE CARD FIX */
.alumni-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill, 210px);
  gap:16px;
  justify-content:start;
  align-items:start;
}

.alumni-card{
  width:210px;
  min-height:320px;
  background:#fff;
  border:1px solid #e4ece4;
  border-radius:16px;
  overflow:hidden;
  box-shadow:0 8px 20px rgba(0,0,0,0.06);
  transition:transform .22s ease, box-shadow .22s ease;
  display:flex;
  flex-direction:column;
}

.alumni-card:hover{
  transform:translateY(-4px);
  box-shadow:0 12px 26px rgba(0,0,0,0.10);
}

.alumni-avatar{
  width:100%;
  height:160px;
  overflow:hidden;
  background:#eef3ee;
  flex-shrink:0;
}

.alumni-avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

.alumni-info{
  padding:12px;
  display:flex;
  flex-direction:column;
  gap:6px;
  flex:1;
}

.alumni-badge{
  display:inline-flex;
  align-items:center;
  gap:5px;
  width:fit-content;
  background:#ecf7ec;
  color:#175515;
  border-radius:999px;
  padding:5px 8px;
  font-size:10px;
  font-weight:700;
  line-height:1;
}

.alumni-info h3{
  margin:0;
  font-size:14px;
  color:#223022;
  line-height:1.25;
  font-weight:800;
  text-transform:uppercase;
  min-height:34px;
  display:-webkit-box;
  -webkit-line-clamp:2;
  -webkit-box-orient:vertical;
  overflow:hidden;
}

.alumni-meta{
  font-size:11px;
  color:#5f6b5f;
  line-height:1.4;
  min-height:54px;
}

.alumni-meta div{
  margin-bottom:2px;
  display:flex;
  align-items:flex-start;
  gap:4px;
}

.alumni-meta i{
  width:14px;
  color:#175515;
  flex-shrink:0;
  margin-top:2px;
}

.view-profile-btn{
  margin-top:auto;
  border:none;
  background:#175515;
  color:#fff;
  border-radius:10px;
  padding:9px 12px;
  font-size:12px;
  font-weight:700;
  cursor:pointer;
  transition:.2s ease;
  width:100%;
}

.view-profile-btn:hover{
  background:#0f6e1d;
}

.no-alumni{
  grid-column:1/-1;
  text-align:center;
  background:#fff;
  border:1px solid #e4ece4;
  border-radius:16px;
  padding:24px 16px;
  color:#6f7b6f;
  font-size:14px;
}

.alumni-modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.58);
  display:none;
  align-items:center;
  justify-content:center;
  z-index:999999;
  padding:18px;
}

.alumni-modal.show{
  display:flex;
}

.alumni-modal-box{
  width:min(700px, 96vw);
  background:#fff;
  border-radius:20px;
  overflow:hidden;
  box-shadow:0 24px 70px rgba(0,0,0,.28);
}

.alumni-modal-top{
  display:grid;
  grid-template-columns:220px 1fr;
  gap:0;
}

.alumni-modal-image{
  background:#edf3ed;
  min-height:100%;
}

.alumni-modal-image img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

.alumni-modal-content{
  padding:22px;
  position:relative;
}

.alumni-modal-close{
  position:absolute;
  top:12px;
  right:14px;
  width:36px;
  height:36px;
  border:none;
  border-radius:50%;
  background:#f1f4f1;
  color:#175515;
  cursor:pointer;
  font-size:19px;
  font-weight:700;
}

.alumni-modal-content h3{
  margin:0 0 10px;
  color:#1f2c1f;
  font-size:24px;
}

.alumni-modal-tag{
  display:inline-block;
  background:#ecf7ec;
  color:#175515;
  border-radius:999px;
  padding:6px 10px;
  font-size:11px;
  font-weight:700;
  margin-bottom:12px;
}

.alumni-modal-details{
  display:grid;
  grid-template-columns:repeat(2, minmax(0, 1fr));
  gap:10px;
  margin-top:12px;
}

.alumni-modal-box-item{
  background:#f8fbf8;
  border:1px solid #e4ece4;
  border-radius:12px;
  padding:11px;
}

.alumni-modal-box-item span{
  display:block;
}

.alumni-modal-box-item .label{
  font-size:10px;
  font-weight:800;
  color:#175515;
  text-transform:uppercase;
  letter-spacing:.35px;
  margin-bottom:6px;
}

.alumni-modal-box-item .value{
  font-size:13px;
  color:#2f3b2f;
  line-height:1.45;
  word-break:break-word;
}

@media (max-width: 768px){
  .alumni-section{
    padding:14px;
  }

  .alumni-controls{
    width:100%;
  }

  .search-box{
    min-width:100%;
  }

  .batch-filter,
  .program-filter,
  .sort-filter{
    width:100%;
    min-width:unset;
  }

  .alumni-grid{
    grid-template-columns:repeat(auto-fill, 180px);
    gap:14px;
    justify-content:center;
  }

  .alumni-card{
    width:180px;
    min-height:290px;
  }

  .alumni-avatar{
    height:140px;
  }

  .alumni-info h3{
    font-size:13px;
    min-height:32px;
  }

  .alumni-meta{
    font-size:10.5px;
    min-height:48px;
  }

  .alumni-modal-top{
    grid-template-columns:1fr;
  }

  .alumni-modal-image{
    height:240px;
  }

  .alumni-modal-details{
    grid-template-columns:1fr;
  }
}

.alumni-modal-socials{
  margin-top:14px;
  display:flex;
  flex-wrap:wrap;
  gap:10px;
}

.alumni-modal-social-link{
  display:inline-flex;
  align-items:center;
  gap:8px;
  text-decoration:none;
  background:#f8fbf8;
  border:1px solid #e4ece4;
  color:#175515;
  border-radius:12px;
  padding:10px 14px;
  font-size:13px;
  font-weight:700;
  transition:.2s ease;
}

.alumni-modal-social-link:hover{
  background:#eef7ee;
  transform:translateY(-1px);
}

/* =========================
   ALUMNI INSIGHTS REDESIGN
========================= */
.insights-page{
  width:100%;
  padding:18px 20px 24px;
  box-sizing:border-box;
}

.insights-hero{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:18px;
  flex-wrap:wrap;
  background:linear-gradient(135deg, #ffffff, #f7fbf7);
  border:1px solid #e2ebe2;
  border-radius:22px;
  padding:22px 22px;
  box-shadow:0 10px 24px rgba(0,0,0,0.05);
  margin-bottom:16px;
}

.insights-hero-badge{
  display:inline-flex;
  align-items:center;
  gap:8px;
  background:#ecf7ec;
  color:#175515;
  border-radius:999px;
  padding:7px 12px;
  font-size:12px;
  font-weight:800;
  margin-bottom:10px;
}

.insights-hero h2{
  margin:0 0 8px 0;
  color:#1e2d1e;
  font-size:30px;
}

.insights-hero p{
  margin:0;
  color:#5e6b5e;
  max-width:640px;
  line-height:1.6;
}

.create-insight-btn{
  border:none;
  background:#175515;
  color:#fff;
  border-radius:12px;
  padding:12px 18px;
  font-size:14px;
  font-weight:700;
  cursor:pointer;
  display:inline-flex;
  align-items:center;
  gap:8px;
  box-shadow:0 8px 18px rgba(23,85,21,0.18);
  transition:.2s ease;
}

.create-insight-btn:hover{
  background:#0f6e1d;
  transform:translateY(-1px);
}

.insight-compose-card{
  background:#fff;
  border:1px solid #e2ebe2;
  border-radius:20px;
  padding:20px;
  box-shadow:0 8px 22px rgba(0,0,0,0.05);
  margin-bottom:16px;
}

.insight-compose-head h3{
  margin:0 0 6px 0;
  color:#175515;
}

.insight-compose-head p{
  margin:0 0 16px 0;
  color:#667266;
  font-size:14px;
}

.compose-grid{
  display:grid;
  grid-template-columns:repeat(2, minmax(0, 1fr));
  gap:14px;
}

.compose-grid .full{
  grid-column:1 / -1;
}

.insight-compose-form label{
  display:block;
  font-size:13px;
  font-weight:700;
  color:#175515;
  margin-bottom:6px;
}

.insight-compose-form input,
.insight-compose-form select,
.insight-compose-form textarea{
  width:100%;
  border:1px solid #d7dfd7;
  border-radius:12px;
  padding:12px 13px;
  box-sizing:border-box;
  outline:none;
  font-size:14px;
  background:#fff;
}

.insight-compose-form textarea{
  resize:vertical;
}

.compose-actions{
  margin-top:16px;
  display:flex;
  justify-content:flex-end;
}

.publish-btn{
  border:none;
  background:#175515;
  color:#fff;
  border-radius:12px;
  padding:12px 18px;
  font-weight:700;
  cursor:pointer;
  display:inline-flex;
  align-items:center;
  gap:8px;
}

.publish-btn:hover{
  background:#0f6e1d;
}

.insights-toolbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  flex-wrap:wrap;
  margin-bottom:16px;
}

.insights-search-wrap{
  display:flex;
  align-items:center;
  gap:10px;
  background:#fff;
  border:1px solid #d8e2d8;
  border-radius:999px;
  padding:0 14px;
  min-width:300px;
  box-shadow:0 4px 12px rgba(0,0,0,0.04);
}

.insights-search-wrap i{
  color:#175515;
}

.insights-search-wrap input{
  border:none;
  outline:none;
  background:transparent;
  padding:12px 0;
  width:100%;
  font-size:14px;
}

.insights-chip-row{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
}

.filter-chip{
  border:1px solid #d8e2d8;
  background:#fff;
  color:#233123;
  border-radius:999px;
  padding:10px 14px;
  font-size:13px;
  font-weight:700;
  cursor:pointer;
  transition:.2s ease;
}

.filter-chip:hover,
.filter-chip.active{
  background:#175515;
  color:#fff;
  border-color:#175515;
}

.insights-layout{
  display:grid;
  grid-template-columns:minmax(0, 1fr) 320px;
  gap:20px;
  align-items:start;
}

.insights-main{
  min-width:0;
}

.insights-sidebar{
  position:sticky;
  top:20px;
  display:flex;
  flex-direction:column;
  gap:16px;
}

.insights-side-card{
  background:#fff;
  border:1px solid #e2ebe2;
  border-radius:18px;
  padding:18px;
  box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.insights-side-card h3{
  margin:0 0 8px 0;
  color:#175515;
}

.side-muted{
  margin:0 0 14px 0;
  font-size:13px;
  color:#7a857a;
}

.side-tags{
  display:flex;
  flex-wrap:wrap;
  gap:10px;
}

.side-tag{
  display:inline-flex;
  align-items:center;
  gap:8px;
  background:#f7faf7;
  border:1px solid #e4ece4;
  color:#175515;
  border-radius:999px;
  padding:9px 12px;
  font-size:12px;
  font-weight:700;
}

.featured-insight-card{
  display:grid;
  grid-template-columns:300px 1fr;
  background:#fff;
  border:1px solid #e2ebe2;
  border-radius:22px;
  overflow:hidden;
  box-shadow:0 10px 24px rgba(0,0,0,0.06);
  margin-bottom:18px;
}

.featured-insight-image{
  min-height:100%;
  background:#edf3ed;
}

.featured-insight-image img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

.featured-insight-content{
  padding:22px;
}

.featured-label{
  display:inline-flex;
  align-items:center;
  gap:8px;
  background:#175515;
  color:#fff;
  border-radius:999px;
  padding:7px 12px;
  font-size:11px;
  font-weight:800;
  margin-bottom:12px;
}

.featured-insight-title{
  margin:0 0 10px 0;
  font-size:26px;
  line-height:1.25;
  color:#1d2a1d;
}

.featured-insight-text{
  margin:0 0 16px 0;
  color:#5c685c;
  line-height:1.65;
  display:-webkit-box;
  -webkit-line-clamp:4;
  -webkit-box-orient:vertical;
  overflow:hidden;
}

.featured-insight-meta{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  flex-wrap:wrap;
}

.featured-author{
  display:flex;
  align-items:center;
  gap:10px;
}

.featured-author img{
  width:42px;
  height:42px;
  border-radius:50%;
  object-fit:cover;
}

.featured-author-name{
  font-size:14px;
  font-weight:700;
  color:#223022;
}

.featured-author-date{
  font-size:12px;
  color:#788478;
}

.read-featured-btn{
  border:none;
  background:#ecf7ec;
  color:#175515;
  border-radius:12px;
  padding:10px 14px;
  font-weight:700;
  cursor:pointer;
}

.read-featured-btn:hover{
  background:#deefde;
}

.insights-feed-grid{
  display:grid;
  grid-template-columns:repeat(2, minmax(0, 1fr));
  gap:18px;
}

.insight-feed-card{
  background:#fff;
  border:1px solid #e2ebe2;
  border-radius:18px;
  overflow:hidden;
  box-shadow:0 8px 20px rgba(0,0,0,0.05);
  display:flex;
  flex-direction:column;
  transition:.22s ease;
}

.insight-feed-card:hover{
  transform:translateY(-3px);
  box-shadow:0 12px 24px rgba(0,0,0,0.08);
}

.insight-feed-image{
  height:210px;
  overflow:hidden;
  background:#edf3ed;
}

.insight-feed-image img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
  transition:transform .28s ease;
}

.insight-feed-card:hover .insight-feed-image img{
  transform:scale(1.04);
}

.insight-feed-body{
  padding:16px;
  display:flex;
  flex-direction:column;
  gap:10px;
  flex:1;
}

.insight-type-badge{
  display:inline-flex;
  align-items:center;
  gap:6px;
  width:fit-content;
  border-radius:999px;
  padding:6px 10px;
  font-size:11px;
  font-weight:800;
}

.insight-type-badge.success{
  background:#eaf7ea;
  color:#175515;
}

.insight-type-badge.achievement{
  background:#fff4df;
  color:#9a6400;
}

.insight-type-badge.job{
  background:#e9f1ff;
  color:#1a56b5;
}

.insight-feed-title{
  margin:0;
  font-size:20px;
  line-height:1.3;
  color:#1e2a1e;
}

.insight-feed-company{
  font-size:13px;
  font-weight:700;
  color:#175515;
}

.insight-feed-desc{
  margin:0;
  color:#5f6c5f;
  line-height:1.6;
  font-size:14px;
  display:-webkit-box;
  -webkit-line-clamp:4;
  -webkit-box-orient:vertical;
  overflow:hidden;
}

.insight-feed-footer{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:10px;
  flex-wrap:wrap;
  margin-top:auto;
}

.insight-feed-author{
  display:flex;
  align-items:center;
  gap:10px;
}

.insight-feed-author img{
  width:36px;
  height:36px;
  border-radius:50%;
  object-fit:cover;
}

.insight-feed-author-name{
  font-size:13px;
  font-weight:700;
  color:#233023;
}

.insight-feed-author-date{
  font-size:11px;
  color:#798479;
}

.read-insight-btn{
  border:none;
  background:#175515;
  color:#fff;
  border-radius:10px;
  padding:9px 12px;
  font-size:12px;
  font-weight:700;
  cursor:pointer;
}

.read-insight-btn:hover{
  background:#0f6e1d;
}

.insight-modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.62);
  z-index:999999;
  align-items:center;
  justify-content:center;
  padding:18px;
}

.insight-modal-box{
  width:min(860px, 96vw);
  max-height:92vh;
  overflow:auto;
  background:#fff;
  border-radius:22px;
  box-shadow:0 24px 70px rgba(0,0,0,.28);
  position:relative;
}

.insight-modal-close{
  position:absolute;
  top:14px;
  right:14px;
  width:40px;
  height:40px;
  border:none;
  border-radius:50%;
  background:#f1f4f1;
  color:#175515;
  font-size:22px;
  cursor:pointer;
  z-index:2;
}

.insight-modal-image-wrap{
  width:100%;
  height:320px;
  background:#edf3ed;
}

.insight-modal-image-wrap img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

.insight-modal-content{
  padding:22px;
}

.insight-modal-content h3{
  margin:10px 0 12px 0;
  font-size:30px;
  color:#1e2a1e;
  line-height:1.25;
}

.insight-modal-meta{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:14px;
  flex-wrap:wrap;
  margin-bottom:16px;
}

.insight-modal-author{
  display:flex;
  align-items:center;
  gap:12px;
}

.insight-modal-author img{
  width:46px;
  height:46px;
  border-radius:50%;
  object-fit:cover;
}

.modal-user-name{
  font-size:14px;
  font-weight:700;
  color:#203020;
}

.modal-post-date{
  font-size:12px;
  color:#748174;
}

.modal-company-chip{
  background:#f2f7f2;
  border:1px solid #e0e9e0;
  color:#175515;
  border-radius:999px;
  padding:9px 12px;
  font-size:12px;
  font-weight:700;
}

.insight-modal-description{
  margin:0;
  color:#475347;
  line-height:1.8;
  font-size:15px;
  white-space:pre-line;
}

.empty-box{
  background:#fff;
  border:1px solid #e2ebe2;
  border-radius:20px;
  padding:32px 18px;
  text-align:center;
  color:#738073;
}

.empty-box i{
  font-size:32px;
  margin-bottom:10px;
  color:#175515;
}

@media (max-width: 1100px){
  .insights-layout{
    grid-template-columns:1fr;
  }

  .insights-sidebar{
    position:static;
  }
}

@media (max-width: 900px){
  .featured-insight-card{
    grid-template-columns:1fr;
  }

  .featured-insight-image{
    height:240px;
  }

  .insights-feed-grid{
    grid-template-columns:1fr;
  }
}

@media (max-width: 768px){
  .insights-page{
    padding:14px;
  }

  .insights-search-wrap{
    min-width:100%;
  }

  .insight-modal-image-wrap{
    height:220px;
  }

  .insight-modal-content h3{
    font-size:24px;
  }

  .compose-grid{
    grid-template-columns:1fr;
  }

  .compose-grid .full{
    grid-column:auto;
  }
}

.insight-modal-topline{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  flex-wrap:wrap;
  margin-bottom:10px;
}

.insight-modal-author-row{
  margin-bottom:16px;
}

.insight-modal-divider{
  width:100%;
  height:1px;
  background:#e7eee7;
  margin:14px 0 18px;
}

.insight-modal-body{
  background:#fbfdfb;
  border:1px solid #e7eee7;
  border-radius:16px;
  padding:18px;
}

.insight-modal-description{
  margin:0;
  color:#475347;
  line-height:1.9;
  font-size:15px;
  white-space:pre-line;
}

.insight-modal-footer{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:12px;
  flex-wrap:wrap;
  margin-top:18px;
}

.insight-modal-footer-note{
  font-size:12px;
  color:#7a857a;
  font-weight:600;
}

.insight-modal-done-btn{
  border:none;
  background:#175515;
  color:#fff;
  border-radius:10px;
  padding:10px 16px;
  font-size:13px;
  font-weight:700;
  cursor:pointer;
  transition:.2s ease;
}

.insight-modal-done-btn:hover{
  background:#0f6e1d;
}

.insight-modal-box.success-theme .insight-modal-image-wrap{
  border-bottom:4px solid #175515;
}

.insight-modal-box.achievement-theme .insight-modal-image-wrap{
  border-bottom:4px solid #c28a00;
}

.insight-modal-box.job-theme .insight-modal-image-wrap{
  border-bottom:4px solid #1a56b5;
}

#username,
#acc_id, #acc_lastname, #acc_firstname, #acc_mi, #acc_course, #acc_campus,
#rec_student_id, #rec_lastname, #rec_firstname, #rec_mi, #rec_course, #rec_campus,
#sid_lastname, #sid_firstname, #sid_mi, #sid_course, #sid_campus {
  text-transform: uppercase;
}


.nav-lock-mark{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  margin-left:6px;
  font-size:11px;
  vertical-align:middle;
  opacity:.9;
}

.nav-lock-mark.locked{
  color:#9a6400;
}

.nav-lock-mark.unlocked{
  color:#175515;
}

.nav-menu a.locked-link{
  position:relative;
}

.nav-menu a.locked-link::after{
  content:"";
}

.register-consent-actions{
  display:flex;
  justify-content:flex-end;
  gap:12px;
  margin-top:22px;
  flex-wrap:wrap;
}

.register-consent-actions button{
  min-width:170px;
  padding:12px 18px;
  border:none;
  border-radius:12px;
  font-size:14px;
  font-weight:700;
  cursor:pointer;
  transition:all .2s ease;
  box-shadow:0 8px 18px rgba(0,0,0,.10);
}

#registerConsentCancel{
  background:#f3f4f6;
  color:#374151;
  border:1px solid #d1d5db;
}

#registerConsentCancel:hover{
  background:#e5e7eb;
  transform:translateY(-1px);
}

#registerConsentConfirm{
  background:linear-gradient(135deg, #175515, #038014);
  color:#ffffff;
}

#registerConsentConfirm:hover{
  background:linear-gradient(135deg, #1b6419, #04961a);
  transform:translateY(-1px);
  box-shadow:0 12px 24px rgba(23,85,21,.22);
}

#registerConsentConfirm:active,
#registerConsentCancel:active{
  transform:translateY(0);
}

@media (max-width: 600px){
  .register-consent-actions{
    flex-direction:column;
  }

  .register-consent-actions button{
    width:100%;
    min-width:unset;
  }
}
</style>
</head>
<body>

<header class="main-header" id="main-header">
  <div class="header-content">

    <div class="left-header-group">
      <div class="logo-container">
        <img src="images/bpcmal.png" alt="Logo" class="headerlogo">
      </div>

      <div class="title-container">
        <p class="welcome">WELCOME TO</p>
        <h1 class="system-title">BULACAN POLYTECHNIC COLLEGE</h1>
        <p class="sub-text">BACHELOR OF SCIENCE IN INFORMATION SYSTEMS</p>
      </div>
    </div>

    <nav class="nav-menu">
      <ul>
        <li><a href="#" id="home-link">Home</a></li>
        <li id="profile-li" style="display:none;">
          <a href="#" id="profile-link">My Profile</a>
        </li>
        <li><a href="#" id="alumni-link">Explore Alumni</a></li>
       <li><a href="#" id="news-link">Career Opportunities</a></li>
        <li><a href="#" id="comgroups-link">Community Groups</a></li>
      </ul>
    </nav>

    <div class="header-right-area">

      <div class="auth-buttons" id="authButtons">
        <button class="auth-btn" id="loginBtn">Login</button>
        <button class="auth-btn register" id="registerBtn">Register</button>
      </div>

      <div class="header-notification" id="headerNotification" style="display:none;">
        <button type="button" class="notif-bell-btn" id="notifBellBtn" title="Notifications">
          <i class="fas fa-bell"></i>
          <span class="notif-badge" id="notifBadge" style="display:none;">0</span>
        </button>

        <div class="notif-hint" id="notifHint" style="display:none;">
          You have a new notification
        </div>

        <div class="notif-dropdown" id="notifDropdown" style="display:none;">
          <div class="notif-dropdown-head">
            <h4>Notifications</h4>
            <div style="display:flex;gap:8px;">
              <button type="button" id="openNotifInboxBtn">Inbox</button>
              <button type="button" id="clearNotifBtn">Read All</button>
            </div>
          </div>

          <div class="notif-list" id="notifList">
            <div class="notif-empty">No notifications yet.</div>
          </div>
        </div>
      </div>

      <div class="user-info" id="userInfo" style="display:none;">
        <span id="headerUserName" class="user-name"></span>
        <img id="headerUserPic" class="user-pic" src="images/default.png" alt="Profile">
        <button id="headerLogoutBtn" class="header-logout-btn">Logout</button>
      </div>

    </div>

  </div>
</header>

<script>
window.CURRENT_USER_ID = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;
console.log("SESSION USER ID =", window.CURRENT_USER_ID);
</script>

<script>
document.addEventListener("keydown", function(e) {
    if (e.ctrlKey && e.altKey && e.key === "F12") {
        window.location.href = "adminside2/admin_login.php";
    }
});
</script>

<main class="main-content" id="main-content">

  <div class="hero-section" id="home-section">
    <div class="hero-particles" aria-hidden="true"></div>

    <i class="fa-solid fa-user-graduate float-icon i1"></i>
    <i class="fa-solid fa-briefcase float-icon i2"></i>
    <i class="fa-solid fa-building-columns float-icon i3"></i>
    <i class="fa-solid fa-award float-icon i4"></i>
    <i class="fa-solid fa-envelope float-icon i5"></i>
    <i class="fa-solid fa-book float-icon i6"></i>
    <i class="fa-solid fa-users float-icon i7"></i>
    <i class="fa-solid fa-lightbulb float-icon i8"></i>
    <i class="fa-solid fa-calendar-days float-icon i9"></i>
    <i class="fa-solid fa-pen float-icon i10"></i>
    <i class="fa-solid fa-network-wired float-icon i11"></i>
    <i class="fa-solid fa-graduation-cap float-icon i12"></i>

    <div class="hero-right-waves" aria-hidden="true"></div>

    <i class="fa-solid fa-graduation-cap fa-float-a" aria-hidden="true"></i>
    <i class="fa-solid fa-book fa-float-b" aria-hidden="true"></i>
    <i class="fa-solid fa-pencil fa-float-c" aria-hidden="true"></i>

    <div class="hero-left">
      <h1 class="hero-title">
        <span>A PLACE FOR ALUMNI TO CONNECT</span>
        <span>LEARN, AND SUCCEED</span>
      </h1>

      <p class="hero-text">
        Rediscover classmates, build networks, and strengthen your professional path.
      </p>

      <div class="top-button-bar" style="
          width: 100%;
          display: flex;
          justify-content: flex-start;
          padding: 0;
          margin-top: 15px;
          position: relative;
          z-index: 5;
      ">
        <button class="header-btn register-btn" id="header-register" style="
            background: #ffffff;
            color: #175515;
            border: 2px solid #175515;
            padding: 10px 24px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            border-radius: 0;
            margin-left: 10px;
            transition: 0.2s ease-in-out;
        "
        onmouseover="this.style.background='#eef5ee'"
        onmouseout="this.style.background='#ffffff'">
          KNOW MORE
        </button>
      </div>
    </div>
  </div>

</main>

<script>
// 10 minutes = 600000 ms
const INACTIVITY_LIMIT = 30 * 60 * 1000; 
let inactivityTimer;

function resetInactivityTimer() {
    if (!isUserLoggedIn()) return;
    clearTimeout(inactivityTimer);
    inactivityTimer = setTimeout(() => {
        forceLogout();
    }, INACTIVITY_LIMIT);
}

["click", "mousemove", "keydown", "scroll", "touchstart"].forEach(event => {
    document.addEventListener(event, resetInactivityTimer);
});

function forceLogout() {
    if (!isUserLoggedIn()) return;

    localStorage.removeItem("isLoggedIn");
    localStorage.removeItem("activeNav");
    localStorage.removeItem("afterRefreshGoProfile");

    fetch("logout.php")
        .finally(() => {
            alert("You have been logged out due to inactivity.");
            window.location.href = window.location.pathname;
        });
}

window.onpopstate = function () {
    if (!isUserLoggedIn()) {
        history.go(1);  
    }
};

function updateHeaderProfileVisibility() {
  const li = document.getElementById("profile-li");
  if (!li) return;
  li.style.display = isUserLoggedIn() ? "block" : "none";
}

function isUserLoggedIn() {
  return localStorage.getItem('isLoggedIn') === 'true';
}

const mainContent = document.getElementById('main-content');
const mainHeader = document.getElementById('main-header');

const homeLink = document.getElementById('home-link');
const profileLink = document.getElementById('profile-link');
const alumniLink = document.getElementById('alumni-link');
const newsLink = document.getElementById('news-link');

const homeHTML = document.getElementById('home-section').outerHTML;

const profileHTML = `
<div class="profile-container">
  <h2>LOGIN</h2>
  <div class="login-box">
    <div class="login-logo">
      <i class="fas fa-graduation-cap fa-3x"></i>
    </div>

    <form id="login-form">
      <input type="text" id="username" placeholder="Username" required>

      <div style="position: relative;">
        <input 
            type="password" 
            id="password" 
            placeholder="Password" 
            required
            style="width:100%;"
        >
      </div>

      <div id="login-recaptcha" style="margin:14px 0;"></div>

      <div class="options">
        <a href="#" id="open-recovery">Can’t access your account?</a>
      </div>

      <div class="buttons">
        <button type="submit" class="btn sign">SIGN IN</button>
        <button type="button" class="btn create" id="show-create">REGISTER</button>
      </div>
    </form>
  </div>
</div>
`;

document.addEventListener("click", function(e) {
    if (e.target.id === "togglePassword") {
        const pass = document.getElementById("password");

        if (pass.type === "password") {
            pass.type = "text";
            e.target.classList.remove("fa-eye");
            e.target.classList.add("fa-eye-slash");
        } else {
            pass.type = "password";
            e.target.classList.remove("fa-eye-slash");
            e.target.classList.add("fa-eye");
        }
    }
});

const createHTML = `
<div class="create-account-container">
    <h2>REGISTER ALUMNI ACCOUNT</h2>

    <div class="create-box">
        <form id="create-form">

            <div class="form-group">
                <label>Student ID:</label>
                <input type="text" id="acc_id" required>
            </div>

            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" id="acc_lastname" required>
            </div>

            <div class="form-group">
                <label>First Name:</label>
                <input type="text" id="acc_firstname" required>
            </div>

            <div class="form-group">
                <label>Middle Name:</label>
                <input type="text" id="acc_mi">
            </div>

            <div class="form-group">
                <label>Program:</label>
                <input 
                    list="program-list"
                    id="acc_course"
                    placeholder="Select or type program"
                    required>

                <datalist id="program-list">
                    <option value="BSIS">
                    <option value="BSAIS">
                    <option value="BSOM">
                    <option value="BTVTED">
                    <option value="ACT">
                    <option value="HRS">
                </datalist>
            </div>

            <div class="form-group">
                <label>Campus:</label>
                <input 
                    list="campus-list"
                    id="acc_campus"
                    placeholder="Select or type campus"
                    required>

                <datalist id="campus-list">
                    <option value="Malolos">
                    <option value="Pandi">
                    <option value="Obando">
                    <option value="Bocaue">
                    <option value="San Rafael">
                    <option value="San Miguel">
                    <option value="SJDM">
                </datalist>
            </div>

            <div class="form-group">
              <label>Year Graduated:</label>
              <select id="acc_grad_year" required>
                  <option value="" disabled selected>Select Year</option>
                  <option value="2026">2026</option>
                  <option value="2025">2025</option>
                  <option value="2024">2024</option>
                  <option value="2023">2023</option>
                  <option value="2022">2022</option>
                  <option value="2021">2021</option>
                  <option value="2020">2020</option>
                  <option value="2019">2019</option>
                  <option value="2018">2018</option>
                  <option value="2017">2017</option>
                  <option value="2016">2016</option>
                  <option value="2015">2015</option>
                  <option value="2014">2014</option>
                  <option value="2013">2013</option>
                  <option value="2012">2012</option>
                  <option value="2011">2011</option>
                  <option value="2010">2010</option>
                  <option value="2009">2009</option>
                  <option value="2008">2008</option>
                  <option value="2007">2007</option>
                  <option value="2006">2006</option>
                  <option value="2005">2005</option>
                  <option value="2004">2004</option>
                  <option value="2003">2003</option>
                  <option value="2002">2002</option>
                  <option value="2001">2001</option>
                  <option value="2000">2000</option>
                  <option value="1972">1972</option>
              </select>
            </div>

            <div class="form-group">
                <label>Provide Email:</label>
                <input type="email" id="acc_email" required>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn create">REGISTER</button>
                <button type="button" class="btn cancel" id="cancel-create">CANCEL</button>
            </div>

        </form>
    </div>
</div>
`;

const otpHTML = `
<div class="create-account-container">
    <h2>EMAIL VERIFICATION</h2>

    <div class="create-box">
        <p style="text-align:center; margin-bottom:20px;">
          We sent a <strong>6-digit verification code</strong> to your provided email.<br>
          Please enter it below to activate your account.
        </p>

        <form id="otp-form">
            <div class="form-group">
                <label>Verification Code:</label>
                <input 
                    type="text"
                    id="otp_code"
                    maxlength="6"
                    placeholder="Enter 6-digit code"
                    style="text-align:center; font-size:20px; letter-spacing:5px;"
                    required>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn create">
                    VERIFY ACCOUNT
                </button>

                <button type="button" class="btn cancel" id="cancel-otp">
                    CANCEL
                </button>
            </div>
        </form>
    </div>
</div>
`;

const recoveryHTML = `
<div class="create-account-container">
    <h2>ACCOUNT RECOVERY</h2>

    <div class="tab-header">
        <button class="tab active" data-tab="account">ACCOUNT RECOVERY</button>
        <button class="tab" data-tab="studentid">STUDENT ID RECOVERY</button>
    </div>

    <div class="create-box">

        <form id="recovery-form">

            <div class="form-group">
                <label>Student ID:</label>
                <input type="text" id="rec_student_id" required>
            </div>

            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" id="rec_lastname" required>
            </div>

            <div class="form-group">
                <label>First Name:</label>
                <input type="text" id="rec_firstname" required>
            </div>

            <div class="form-group">
                <label>Middle Name:</label>
                <input type="text" id="rec_mi" maxlength="12">
            </div>

            <div class="form-group">
                <label>Program:</label>
                <input
                    list="program-list"
                    id="rec_course"
                    placeholder="Select or type program"
                    required>
            </div>

            <div class="form-group">
                <label>Campus:</label>
                <input
                    list="campus-list"
                    id="rec_campus"
                    placeholder="Select or type campus"
                    required>
            </div>

            <div class="form-group">
              <label>Year Graduated:</label>
              <select id="rec_grad_year" required>
                  <option value="" disabled selected>Select Year</option>
                  <option value="2026">2026</option>
                  <option value="2025">2025</option>
                  <option value="2024">2024</option>
                  <option value="2023">2023</option>
                  <option value="2022">2022</option>
                  <option value="2021">2021</option>
                  <option value="2020">2020</option>
                  <option value="2019">2019</option>
                  <option value="2018">2018</option>
                  <option value="2017">2017</option>
                  <option value="2016">2016</option>
                  <option value="2015">2015</option>
                  <option value="2014">2014</option>
                  <option value="2013">2013</option>
                  <option value="2012">2012</option>
                  <option value="2011">2011</option>
                  <option value="2010">2010</option>
                  <option value="1972">1972</option>
              </select>
            </div>

            <div class="form-group">
                <label>Provide Email:</label>
                <input type="email" id="rec_email" required>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn create">SUBMIT REQUEST</button>
                <button type="button" class="btn cancel" id="cancel-recovery">CANCEL</button>
            </div>
        </form>

        <form id="studentid-form" style="display:none;">

            <div class="form-group">
                <label>Last Name:</label>
                <input type="text" id="sid_lastname" required>
            </div>

            <div class="form-group">
                <label>First Name:</label>
                <input type="text" id="sid_firstname" required>
            </div>

            <div class="form-group">
                <label>Middle Name:</label>
                <input type="text" id="sid_mi" maxlength="12">
            </div>

            <div class="form-group">
                <label>Program:</label>
                <input
                    list="program-list"
                    id="sid_course"
                    placeholder="Select or type program"
                    required>
            </div>

            <div class="form-group">
                <label>Campus:</label>
                <input
                    list="campus-list"
                    id="sid_campus"
                    placeholder="Select or type campus"
                    required>
            </div>

            <div class="form-group">
              <label>Year Graduated:</label>
              <select id="sid_grad_year" required>
                  <option value="" disabled selected>Select Year</option>
                  <option value="2026">2026</option>
                  <option value="2025">2025</option>
                  <option value="2024">2024</option>
                  <option value="2023">2023</option>
                  <option value="2022">2022</option>
                  <option value="2021">2021</option>
                  <option value="2020">2020</option>
                  <option value="2019">2019</option>
                  <option value="2018">2018</option>
                  <option value="2017">2017</option>
                  <option value="2016">2016</option>
                  <option value="2015">2015</option>
                  <option value="2014">2014</option>
                  <option value="2013">2013</option>
                  <option value="2012">2012</option>
                  <option value="2011">2011</option>
                  <option value="2010">2010</option>
                  <option value="1972">1972</option>
              </select>
            </div>

            <div class="form-group">
                <label>Provide Email:</label>
                <input type="email" id="sid_email" required>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn create">RECOVER STUDENT ID</button>
            </div>
        </form>

        <datalist id="program-list">
            <option value="BSIS">
            <option value="BSAIS">
            <option value="BSOM">
            <option value="BTVTED">
            <option value="ACT">
            <option value="HRS">
        </datalist>

        <datalist id="campus-list">
            <option value="Malolos">
            <option value="Pandi">
            <option value="Obando">
            <option value="Bocaue">
            <option value="San Rafael">
            <option value="San Miguel">
            <option value="SJDM">
        </datalist>

    </div>
</div>
`;

const restrictedHTML = `
<div class="restricted-container">
    <div class="restricted-box">
        <i class="fas fa-lock fa-3x"></i>
        <h3>Access Restricted</h3>
        <p>You must have an account to access this section.</p>
    </div>
</div>
`;

const myProfileHTML = ` 
<div class="my-profile-container">
  <style>
    .my-profile-container{
      width:100%;
    }

    .profile-shell,
    .profile-card,
    #profile-view-section{
      width:100%;
      height:auto !important;
      min-height:0 !important;
      overflow:visible !important;
    }

    .profile-card{
      display:block !important;
    }

    .profile-overview{
      display:grid;
      grid-template-columns:260px 1fr;
      gap:24px;
      width:100%;
      align-items:start;
    }

    .profile-side-card,
    .profile-main-card,
    .profile-group-card{
      background:#ffffff;
      border:1px solid #e3ebe3;
      border-radius:18px;
      box-shadow:0 8px 24px rgba(0,0,0,0.06);
    }

    .profile-side-card{
      padding:24px 18px;
      text-align:center;
      height:auto !important;
      overflow:visible !important;
    }

    .profile-side-card img{
      width:150px;
      height:150px;
      border-radius:50%;
      object-fit:cover;
      border:4px solid #edf6ed;
      box-shadow:0 6px 18px rgba(0,0,0,0.10);
    }

    .profile-main-card{
      padding:22px;
      height:auto !important;
      min-height:0 !important;
      overflow:visible !important;
    }

    .profile-top-head{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:14px;
      flex-wrap:wrap;
      margin-bottom:18px;
    }

    .profile-top-head h3{
      margin:0;
      color:#175515;
      font-size:24px;
      line-height:1.2;
    }

    .profile-top-head p{
      margin:5px 0 0 0;
      color:#6a766a;
      font-size:13px;
    }

    .profile-group-card{
      padding:18px;
      margin-bottom:18px;
      height:auto !important;
      min-height:0 !important;
      overflow:visible !important;
    }

    .profile-group-title{
      margin:0 0 14px 0;
      color:#175515;
      font-size:16px;
      font-weight:700;
      padding-left:10px;
      border-left:4px solid #175515;
    }

    .profile-info-grid{
      display:grid;
      grid-template-columns:repeat(2, minmax(0, 1fr));
      gap:14px;
    }

    .profile-info-box{
      background:#f8fbf8;
      border:1px solid #e2ebe2;
      border-radius:14px;
      padding:12px 14px;
      min-height:72px;
      height:auto !important;
      overflow:visible !important;
    }

    .profile-info-label{
      display:block;
      font-size:12px;
      font-weight:800;
      color:#175515;
      text-transform:uppercase;
      letter-spacing:.35px;
      margin-bottom:6px;
    }

    .profile-info-value{
      display:block;
      font-size:15px;
      color:#2d2d2d;
      line-height:1.45;
      word-break:break-word;
    }

    .upload-photo-link{
      display:inline-block;
      margin-top:14px;
      color:#175515;
      font-weight:600;
      text-decoration:none;
      background:#eef5ee;
      padding:10px 16px;
      border-radius:10px;
    }

    .profile-social-card{
      margin-top:18px;
      text-align:left;
      background:#f8fbf8;
      border:1px solid #e2ebe2;
      border-radius:14px;
      padding:14px;
    }

    .profile-social-head{
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:center;
      gap:10px;
      margin-bottom:12px;
    }

    .profile-social-title{
      font-size:13px;
      font-weight:800;
      color:#175515;
      text-transform:uppercase;
      letter-spacing:.35px;
      margin:0;
    }

    .profile-social-add-btn{
      border:none;
      background:#175515;
      color:#fff;
      border-radius:10px;
      padding:8px 12px;
      font-size:12px;
      font-weight:700;
      cursor:pointer;
      display:inline-flex;
      align-items:center;
      gap:6px;
      transition:.2s ease;
    }

    .profile-social-add-btn:hover{
      background:#0f6e1d;
      transform:translateY(-1px);
    }

    .profile-social-list{
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .profile-social-item{
      display:flex;
      align-items:center;
      gap:10px;
      padding:10px 12px;
      border-radius:12px;
      background:#ffffff;
      border:1px solid #e4ece4;
      text-decoration:none;
      color:#2d2d2d;
      transition:.2s ease;
      font-size:14px;
      font-weight:600;
      word-break:break-word;
    }

    .profile-social-item:hover{
      transform:translateY(-1px);
      box-shadow:0 8px 18px rgba(0,0,0,0.06);
      border-color:#cfe1cf;
    }

    .profile-social-item i{
      width:18px;
      text-align:center;
      color:#175515;
      font-size:15px;
      flex-shrink:0;
    }

    .profile-social-empty{
      font-size:13px;
      color:#7a857a;
      line-height:1.5;
      background:#fff;
      border:1px dashed #d9e5d9;
      border-radius:12px;
      padding:12px;
    }

    .profile-publish-wrap{
      margin-top:10px;
    }

    .pass-wrap{
      position:relative;
      margin-bottom:14px;
    }

    .pass-wrap input{
      width:100%;
      padding:12px 42px 12px 12px;
      border:1px solid #d8dfd8;
      border-radius:10px;
      outline:none;
      box-sizing:border-box;
    }

    .pass-wrap i{
      position:absolute;
      right:14px;
      top:50%;
      transform:translateY(-50%);
      color:#175515;
      cursor:pointer;
    }

    .edit-popup,
    .social-links-popup{
      position:fixed;
      inset:0;
      background:rgba(0,0,0,.55);
      display:none;
      align-items:center;
      justify-content:center;
      z-index:99999;
      padding:18px;
    }

    .edit-popup.show,
    .social-links-popup.show{
      display:flex;
    }

    .edit-popup-content{
      width:min(980px, 98vw);
      max-height:92vh;
      overflow:auto;
      background:#fff;
      border-radius:18px;
      padding:22px;
      box-shadow:0 25px 70px rgba(0,0,0,.28);
    }

    .social-links-box{
      width:min(520px, 96vw);
      background:#fff;
      border-radius:18px;
      padding:22px;
      box-shadow:0 25px 70px rgba(0,0,0,.28);
    }

    .social-links-box h3{
      margin:0 0 16px 0;
      color:#175515;
    }

    .social-links-box label{
      display:block;
      font-size:13px;
      font-weight:700;
      color:#175515;
      margin-bottom:6px;
    }

    .social-links-box input{
      width:100%;
      padding:11px 12px;
      border:1px solid #d7dfd7;
      border-radius:10px;
      outline:none;
      box-sizing:border-box;
      margin-bottom:14px;
    }

    .social-links-box small{
      display:block;
      margin-top:-8px;
      margin-bottom:12px;
      color:#6b746b;
      font-size:12px;
      line-height:1.4;
    }

    .social-links-actions{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      flex-wrap:wrap;
      margin-top:6px;
    }

    .edit-form-grid{
      display:grid;
      grid-template-columns:repeat(2, minmax(240px,1fr));
      gap:14px;
      margin-top:16px;
    }

    .edit-form-grid label{
      display:block;
      font-size:13px;
      font-weight:700;
      color:#175515;
      margin-bottom:6px;
    }

    .edit-form-grid input,
    .edit-form-grid select{
      width:100%;
      padding:11px 12px;
      border:1px solid #d7dfd7;
      border-radius:10px;
      outline:none;
      box-sizing:border-box;
      background:#fff;
    }

    .edit-form-grid input[disabled],
    .edit-form-grid select[disabled],
    .edit-form-grid input[readonly]{
      background:#f3f5f3;
      color:#6b746b;
      cursor:not-allowed;
    }

    .edit-form-grid small{
      display:block;
      margin-top:6px;
      color:#6b746b;
      font-size:12px;
      line-height:1.4;
    }

    .edit-buttons-row{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      margin-top:18px;
      flex-wrap:wrap;
      position:sticky;
      bottom:0;
      background:#fff;
      padding-top:14px;
    }

    .profile-progress-wrap{
      display:flex;
      flex-direction:column;
      gap:16px;
    }

    .profile-progress-top{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      gap:12px;
      flex-wrap:wrap;
    }

    .profile-progress-label{
      font-size:12px;
      font-weight:800;
      color:#175515;
      text-transform:uppercase;
      letter-spacing:.35px;
      margin-bottom:6px;
    }

    .profile-progress-percent{
      display:flex;
      flex-direction:column;
      gap:4px;
    }

    .profile-progress-percent span{
      font-size:28px;
      font-weight:800;
      color:#1f2f1f;
      line-height:1;
    }

    .profile-progress-percent small{
      font-size:12px;
      color:#6f7b6f;
      line-height:1.4;
    }

    .profile-progress-bar{
      width:100%;
      height:14px;
      background:#edf3ed;
      border-radius:999px;
      overflow:hidden;
      border:1px solid #e1e9e1;
    }

    .profile-progress-fill{
      height:100%;
      border-radius:999px;
      background:linear-gradient(90deg, #175515, #27a844);
      transition:width .35s ease;
    }

    .profile-sub-label{
      font-size:12px;
      font-weight:800;
      color:#175515;
      text-transform:uppercase;
      letter-spacing:.35px;
      margin-bottom:8px;
    }

    .profile-missing-fields{
      display:flex;
      flex-wrap:wrap;
      gap:8px;
    }

    .missing-chip{
      display:inline-flex;
      align-items:center;
      background:#fff5f5;
      color:#9b1c1c;
      border:1px solid #f0caca;
      border-radius:999px;
      padding:7px 10px;
      font-size:12px;
      font-weight:700;
      line-height:1.2;
    }

    .profile-empty-note{
      font-size:13px;
      color:#6f7b6f;
      background:#f8fbf8;
      border:1px dashed #d8e3d8;
      border-radius:12px;
      padding:10px 12px;
    }

    .profile-feature-access-grid{
  display:grid;
  grid-template-columns:repeat(3, minmax(0, 1fr));
  gap:12px;
}

.feature-access-box{
  background:#f8fbf8;
  border:1px solid #e2ebe2;
  border-radius:14px;
  padding:14px;
  min-height:110px;
}

.feature-access-clickable{
  cursor:pointer;
  transition:.2s ease;
}

.feature-access-clickable:hover{
  transform:translateY(-2px);
  box-shadow:0 10px 20px rgba(0,0,0,0.06);
  border-color:#cfe1cf;
  background:#fdfefd;
}

    .feature-access-head{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:10px;
      margin-bottom:10px;
      flex-wrap:wrap;
    }

    .feature-access-head span:first-child{
      font-size:14px;
      font-weight:800;
      color:#213021;
    }

    .feature-access-text{
      font-size:12.5px;
      color:#5f6c5f;
      line-height:1.55;
    }

    .unlock-badge{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      min-width:74px;
      padding:6px 10px;
      border-radius:999px;
      font-size:11px;
      font-weight:800;
      text-transform:uppercase;
      letter-spacing:.3px;
    }

    .unlock-badge.unlocked{
      background:#eaf7ea;
      color:#175515;
      border:1px solid #cfe7cf;
    }

    .unlock-badge.locked{
      background:#fff4e5;
      color:#9a6400;
      border:1px solid #f1ddba;
    }

    @media (max-width: 900px){
      .profile-overview{
        grid-template-columns:1fr;
      }

      .profile-info-grid,
      .edit-form-grid{
        grid-template-columns:1fr;
      }

      .edit-popup,
      .social-links-popup{
        padding:10px;
      }

      .edit-popup-content{
        padding:16px;
        max-height:94vh;
      }

      .profile-top-head{
        align-items:flex-start;
      }

      .profile-top-head button{
        width:100%;
      }

      .profile-feature-access-grid{
        grid-template-columns:1fr;
      }
    }
    @media (max-width: 600px){
  #edit-birth-month,
  #edit-birth-day,
  #edit-birth-year{
    min-width:0;
  }
}
  </style>

  <h2>MY PROFILE</h2>

  <div class="tab-header">
      <button class="tab active" data-tab="profile">VIEW PROFILE</button>
      <button class="tab" data-tab="password">CHANGE PASSWORD</button>
  </div>

  <div class="profile-card" style="display:block; width:100%;">

      <div id="profile-view-section" class="profile-shell" style="width:100%;">
          <div class="profile-overview">

              <div class="profile-side-card">
                  <img id="profile-pic-img" src="images/default.png" alt="Profile">
                  <input type="file" id="upload-photo-input" style="display:none">
                  <p><a href="#" id="upload-photo-btn" class="upload-photo-link">Upload Photo</a></p>

                  <div class="profile-social-card">
                    <div class="profile-social-head">
                      <div class="profile-social-title"></div>
                      <button type="button" id="open-social-links-btn" class="profile-social-add-btn">
                        <i class="fas fa-plus"></i> Add Link
                      </button>
                    </div>

                    <div class="profile-social-list" id="profile-social-list">
                      <div class="profile-social-empty">No social media links added yet.</div>
                    </div>
                  </div>
              </div>

              <div class="profile-main-card">
                  <div class="profile-group-card" id="profile-progress-card">
                    <h4 class="profile-group-title">Profile Completion & Feature Access</h4>

                    <div class="profile-progress-wrap">
                      <div class="profile-progress-top">
                        <div>
                          <div class="profile-progress-label">Completion Progress</div>
                          <div class="profile-progress-percent">
                            <span id="profile-progress-percent">0%</span>
                            <small id="profile-progress-summary">0 of 0 required fields completed</small>
                          </div>
                        </div>
                      </div>

                      <div class="profile-progress-bar">
                        <div id="profile-progress-fill" class="profile-progress-fill" style="width:0%;"></div>
                      </div>

                      <div class="profile-missing-wrap">
                        <div class="profile-sub-label">Missing Fields</div>
                        <div id="profile-missing-fields" class="profile-missing-fields">
                          <span class="profile-empty-note">Loading missing fields...</span>
                        </div>
                      </div>

                      <div class="profile-feature-access-grid">
                        <div class="feature-access-box feature-access-clickable" id="feature-box-explore">
                          <div class="feature-access-head">
                            <span>Explore Alumni</span>
                            <span id="unlock-explore-badge" class="unlock-badge locked">Locked</span>
                          </div>
                          <div id="unlock-explore-text" class="feature-access-text">
                            Requires 80% profile completion.
                          </div>
                        </div>

                        <div class="feature-access-box feature-access-clickable" id="feature-box-career">
                          <div class="feature-access-head">
                            <span>Career Opportunities</span>
                            <span id="unlock-career-badge" class="unlock-badge locked">Locked</span>
                          </div>
                          <div id="unlock-career-text" class="feature-access-text">
                            Requires 100% profile completion and 3 account days.
                          </div>
                        </div>

                        <div class="feature-access-box feature-access-clickable" id="feature-box-groups">
                          <div class="feature-access-head">
                            <span>Community Groups</span>
                            <span id="unlock-groups-badge" class="unlock-badge locked">Locked</span>
                          </div>
                          <div id="unlock-groups-text" class="feature-access-text">
                            Requires 100% profile completion and 5 account days.
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="profile-top-head">
                      <div>
                          <h3 id="profile-main-name">My Information</h3>
                          <p></p>
                      </div>

                      <button id="open-edit-form" class="profile-edit-btn">
                        <i class="fas fa-pen"></i>
                        <span>Edit Profile</span>
                      </button>
                  </div>

                  <div class="profile-group-card">
                      <h4 class="profile-group-title">Personal Information</h4>
                      <div class="profile-info-grid">
                          <div class="profile-info-box">
                              <span class="profile-info-label">Full Name</span>
                              <span id="name-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Email Address</span>
                              <span id="email-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Phone Number</span>
                              <span id="phone-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Current Address</span>
                              <span id="address-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Birth Date</span>
                              <span id="birth_date-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Age</span>
                              <span id="age-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Civil Status</span>
                              <span id="civil_status-text" class="profile-info-value">—</span>
                          </div>
                      </div>
                  </div>

                  <div class="profile-group-card">
                      <h4 class="profile-group-title">Academic Information</h4>
                      <div class="profile-info-grid">
                          <div class="profile-info-box">
                              <span class="profile-info-label">Program Degree</span>
                              <span id="program-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Year Graduated</span>
                              <span id="year-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Campus</span>
                              <span id="campus-text" class="profile-info-value">—</span>
                          </div>
                      </div>
                  </div>

                  <div class="profile-group-card">
                      <h4 class="profile-group-title">Employment Information</h4>
                      <div class="profile-info-grid">
                          <div class="profile-info-box">
                              <span class="profile-info-label">Employment Status</span>
                              <span id="employment-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Current Company</span>
                              <span id="company-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Company Address</span>
                              <span id="company-address-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Date Started</span>
                              <span id="date-started-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Employment Type</span>
                              <span id="role-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Job Title</span>
                              <span id="job-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Years of Experience</span>
                              <span id="experience-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Average Salary (Optional)</span>
                              <span id="salary-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">First job waiting time</span>
                              <span id="time_before_first_job-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Reason for Unemployment</span>
                              <span id="unemployment_reason-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Currently Looking for Work</span>
                              <span id="looking_for_work-text" class="profile-info-value">—</span>
                          </div>

                          <div class="profile-info-box">
                              <span class="profile-info-label">Currently Pursuing Further Studies</span>
                              <span id="pursuing_further_studies-text" class="profile-info-value">—</span>
                          </div>
                      </div>
                  </div>

                  <div class="profile-publish-wrap">
                      <button id="publish-profile-btn"
                          data-published="0"
                          style="
                              margin-top:15px;
                              background:#175515;
                              color:white;
                              padding:10px 18px;
                              border:none;
                              border-radius:6px;
                              font-weight:600;
                              cursor:pointer;">
                          POST TO PUBLIC
                      </button>
                  </div>
              </div>
          </div>
      </div>

      <div id="change-password-section" style="display:none; margin-top:20px;">
          <h3 style="text-align:center;">CHANGE PASSWORD</h3>

          <div style="width:320px; margin:0 auto;">

              <label>Current Password:</label>
              <div class="pass-wrap">
                  <input type="password" id="current-password">
                  <i class="fas fa-eye toggle-pass" data-target="current-password"></i>
              </div>

              <label>New Password:</label>
              <div class="pass-wrap">
                  <input type="password" id="new-password">
                  <i class="fas fa-eye toggle-pass" data-target="new-password"></i>
              </div>

              <label>Confirm Password:</label>
              <div class="pass-wrap">
                  <input type="password" id="confirm-password">
                  <i class="fas fa-eye toggle-pass" data-target="confirm-password"></i>
              </div>

              <button id="save-password-btn" style="
                  width:100%;
                  margin-top:18px;
                  background:#038014;
                  color:white;
                  padding:12px;
                  border:none;
                  border-radius:6px;
                  font-weight:600;
                  cursor:pointer;">
                  SAVE PASSWORD
              </button>
          </div>
      </div>

  </div>
</div>

<div id="edit-profile-popup" class="edit-popup" aria-hidden="true">
  <div class="edit-popup-content" role="dialog" aria-modal="true">
    <h3>Edit Profile Information</h3>

    <div class="edit-form-grid">

      <div>
        <label>Full Name:</label>
        <input type="text" id="edit-name" disabled>
      </div>

      <div>
        <label>Program Degree:</label>
        <select id="edit-program" disabled>
          <option value="" disabled selected>Select Program</option>
          <option value="BSIS">BSIS</option>
          <option value="BSAIS">BSAIS</option>
          <option value="BSOM">BSOM</option>
          <option value="BTVTED">BTVTED</option>
          <option value="ACT">ACT</option>
          <option value="HRS">HRS</option>
        </select>
      </div>

      <div>
        <label>Email Address:</label>
        <input type="email" id="edit-email">
      </div>

      <div>
        <label>Year Graduated:</label>
        <select id="edit-year" disabled>
          <option value="" disabled selected>Select Year</option>
          <option value="2026">2026</option>
          <option value="2025">2025</option>
          <option value="2024">2024</option>
          <option value="2023">2023</option>
          <option value="2022">2022</option>
          <option value="2021">2021</option>
          <option value="2020">2020</option>
          <option value="2019">2019</option>
          <option value="2018">2018</option>
          <option value="2017">2017</option>
          <option value="2016">2016</option>
          <option value="2015">2015</option>
          <option value="2014">2014</option>
          <option value="2013">2013</option>
          <option value="2012">2012</option>
          <option value="2011">2011</option>
          <option value="2010">2010</option>
          <option value="2009">2009</option>
          <option value="2008">2008</option>
          <option value="2007">2007</option>
          <option value="2006">2006</option>
          <option value="2005">2005</option>
          <option value="2004">2004</option>
          <option value="2003">2003</option>
          <option value="2002">2002</option>
          <option value="2001">2001</option>
          <option value="2000">2000</option>
          <option value="1972">1972</option>
        </select>
      </div>

      <div>
        <label>Campus:</label>
        <select id="edit-campus" disabled>
          <option value="" disabled selected>Select Campus</option>
          <option value="Malolos">Malolos</option>
          <option value="Pandi">Pandi</option>
          <option value="Obando">Obando</option>
          <option value="Bocaue">Bocaue</option>
          <option value="San Rafael">San Rafael</option>
          <option value="San Miguel">San Miguel</option>
          <option value="SJDM">SJDM</option>
        </select>
      </div>

      <div>
        <label>Phone Number:</label>
        <input type="text" id="edit-phone" maxlength="11" inputmode="numeric" placeholder="09XXXXXXXXX">
      </div>

      <div>
        <label>Current Address:</label>
        <input type="text" id="edit-address">
      </div>

      <div>
  <label>Birth Date:</label>
  <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px;">
    <select id="edit-birth-month">
      <option value="">Select Month</option>
      <option value="01">January</option>
      <option value="02">February</option>
      <option value="03">March</option>
      <option value="04">April</option>
      <option value="05">May</option>
      <option value="06">June</option>
      <option value="07">July</option>
      <option value="08">August</option>
      <option value="09">September</option>
      <option value="10">October</option>
      <option value="11">November</option>
      <option value="12">December</option>
    </select>

    <select id="edit-birth-day">
      <option value="">Select Day</option>
    </select>

    <select id="edit-birth-year">
      <option value="">Select Year</option>
    </select>
  </div>
</div>

      <div>
        <label>Age:</label>
        <input type="text" id="edit-age" readonly>
      </div>

      <div>
        <label>Civil Status:</label>
        <select id="edit-civil-status">
          <option value="" selected>Select Civil Status</option>
          <option value="Single">Single</option>
          <option value="Married">Married</option>
          <option value="Widowed">Widowed</option>
          <option value="Separated">Separated</option>
        </select>
      </div>

      <div>
        <label>Employment Status:</label>
        <select id="edit-employment-status">
          <option value="" disabled selected>Select Status</option>
          <option value="Employed">Employed</option>
          <option value="Unemployed">Unemployed</option>
        </select>
      </div>

      <div>
        <label>First job waiting time:</label>
        <select id="edit-time-before-first-job">
          <option value="" selected>Select Duration</option>
          <option value="Less than 1 month">Less than 1 month</option>
          <option value="1 to 3 months">1 to 3 months</option>
          <option value="4 to 6 months">4 to 6 months</option>
          <option value="7 months to 1 year">7 months to 1 year</option>
          <option value="More than 1 year">More than 1 year</option>
        </select>
      </div>

      <div>
        <label>Current Company:</label>
        <input type="text" id="edit-company" placeholder="Enter company name">
      </div>

      <div>
        <label>Company Address:</label>
        <input type="text" id="edit-company-address" placeholder="Enter company address">
      </div>

      <div>
        <label>Date Started:</label>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
          <select id="edit-date-started-month">
            <option value="">Select Month</option>
            <option value="01">January</option>
            <option value="02">February</option>
            <option value="03">March</option>
            <option value="04">April</option>
            <option value="05">May</option>
            <option value="06">June</option>
            <option value="07">July</option>
            <option value="08">August</option>
            <option value="09">September</option>
            <option value="10">October</option>
            <option value="11">November</option>
            <option value="12">December</option>
          </select>

          <select id="edit-date-started-year">
            <option value="">Select Year</option>
          </select>
        </div>
      </div>

      <div>
        <label>Employment Type:</label>
        <select id="edit-role">
          <option value="" disabled selected>Select Employment Type</option>
          <option value="Permanent">Permanent</option>
          <option value="Contract">Contract</option>
          <option value="Part-Time">Part-Time</option>
          <option value="Freelance">Freelance</option>
          <option value="Self-Employed">Self-Employed</option>
        </select>
      </div>

      <div>
        <label>Job Title:</label>
        <select id="edit-job">
          <option value="" disabled selected>Select Job Title</option>
          <option value="Administrative Assistant">Administrative Assistant</option>
          <option value="Application Support Specialist">Application Support Specialist</option>
          <option value="Accounting Clerk">Accounting Clerk</option>
          <option value="Accounting Staff">Accounting Staff</option>
          <option value="Accounting Information Systems Analyst">Accounting Information Systems Analyst</option>
          <option value="Auditor">Auditor</option>
          <option value="Business Analyst">Business Analyst</option>
          <option value="Bookkeeper">Bookkeeper</option>
          <option value="Computer Technician">Computer Technician</option>
          <option value="Customer Service Representative">Customer Service Representative</option>
          <option value="Curriculum Developer">Curriculum Developer</option>
          <option value="Data Encoder">Data Encoder</option>
          <option value="Data Entry Clerk">Data Entry Clerk</option>
          <option value="Database Administrator">Database Administrator</option>
          <option value="ERP Specialist">ERP Specialist</option>
          <option value="Executive Assistant">Executive Assistant</option>
          <option value="Financial Analyst">Financial Analyst</option>
          <option value="Hardware Technician">Hardware Technician</option>
          <option value="Help Desk Support">Help Desk Support</option>
          <option value="HR Assistant">HR Assistant</option>
          <option value="Instructor (Technical/Vocational)">Instructor (Technical/Vocational)</option>
          <option value="IT Project Coordinator">IT Project Coordinator</option>
          <option value="IT Support Specialist">IT Support Specialist</option>
          <option value="IT Support Technician">IT Support Technician</option>
          <option value="Junior Programmer">Junior Programmer</option>
          <option value="Junior Web Developer">Junior Web Developer</option>
          <option value="Network Technician">Network Technician</option>
          <option value="Office Assistant">Office Assistant</option>
          <option value="Office Manager">Office Manager</option>
          <option value="Operations Assistant">Operations Assistant</option>
          <option value="Payroll Specialist">Payroll Specialist</option>
          <option value="QA Tester / Software Tester">QA Tester / Software Tester</option>
          <option value="Records Officer">Records Officer</option>
          <option value="Secretary">Secretary</option>
          <option value="Senior High School Teacher">Senior High School Teacher</option>
          <option value="Skills Trainer">Skills Trainer</option>
          <option value="Software Developer">Software Developer</option>
          <option value="Systems Administrator">Systems Administrator</option>
          <option value="Systems Analyst">Systems Analyst</option>
          <option value="Technical Support Specialist">Technical Support Specialist</option>
          <option value="Technical-Vocational Teacher">Technical-Vocational Teacher</option>
          <option value="Training Coordinator">Training Coordinator</option>
          <option value="TVET Trainer">TVET Trainer</option>
          <option value="Web Developer">Web Developer</option>
          <option value="Others">Others (Specify)</option>
        </select>

        <input
          type="text"
          id="edit-job-other"
          placeholder="Specify other job title"
          style="display:none; margin-top:10px;"
        >
      </div>

      <div>
        <label>Years of Experience:</label>
        <input type="text" id="edit-experience" placeholder="Auto-calculated from date started" readonly>
      </div>

      <div>
        <label>Average Salary:</label>
        <select id="edit-salary">
          <option value="" selected>Prefer not to say</option>
          <option value="Below ₱10,000">Below ₱10,000</option>
          <option value="₱10,000 - ₱20,000">₱10,000 - ₱20,000</option>
          <option value="₱20,001 - ₱30,000">₱20,001 - ₱30,000</option>
          <option value="₱30,001 - ₱40,000">₱30,001 - ₱40,000</option>
          <option value="₱40,001 - ₱50,000">₱40,001 - ₱50,000</option>
          <option value="₱50,001 - ₱70,000">₱50,001 - ₱70,000</option>
          <option value="₱70,001 - ₱100,000">₱70,001 - ₱100,000</option>
          <option value="Above ₱100,000">Above ₱100,000</option>
        </select>
      </div>

      <div>
        <label>Reason for Unemployment:</label>
        <select id="edit-unemployment-reason">
          <option value="" selected>Select Reason</option>
          <option value="Still looking for a job">Still looking for a job</option>
          <option value="Pursuing further studies">Pursuing further studies</option>
          <option value="Family responsibilities">Family responsibilities</option>
          <option value="Health reasons">Health reasons</option>
          <option value="Personal choice">Personal choice</option>
          <option value="Other">Other</option>
        </select>
      </div>

      <div>
        <label>Currently Looking for Work:</label>
        <select id="edit-looking-for-work">
          <option value="" selected>Select Option</option>
          <option value="Yes">Yes</option>
          <option value="No">No</option>
        </select>
      </div>

      <div>
        <label>Currently Pursuing Further Studies:</label>
        <select id="edit-pursuing-further-studies">
          <option value="" selected>Select Option</option>
          <option value="Yes">Yes</option>
          <option value="No">No</option>
        </select>
      </div>

    </div>

    <div class="edit-buttons-row">
      <button id="save-edit-profile" class="btn save">Save Changes</button>
      <button id="cancel-edit-profile" class="btn cancel">Cancel</button>
    </div>

  </div>
</div>

<div id="social-links-popup" class="social-links-popup" aria-hidden="true">
  <div class="social-links-box">
    <h3>Social Media Links</h3>

    <div>
      <label>Facebook Profile Link</label>
      <input type="url" id="social-facebook-input" placeholder="https://facebook.com/yourprofile">
      <small>Add your Facebook profile link so other alumni can contact you.</small>
    </div>

    <div>
      <label>LinkedIn Profile Link</label>
      <input type="url" id="social-linkedin-input" placeholder="https://linkedin.com/in/yourprofile">
      <small>Add your LinkedIn profile link for professional networking.</small>
    </div>

    <div class="social-links-actions">
      <button type="button" id="cancel-social-links" class="btn cancel">Cancel</button>
      <button type="button" id="save-social-links" class="btn save">Save Links</button>
    </div>
  </div>
</div>
`;

const insightsHTML = `
<div class="insights-page">

  <div class="insights-hero">
    <div class="insights-hero-left">
      <span class="insights-hero-badge">
        <i class="fas fa-briefcase"></i> Career Opportunities
      </span>
      <h2>Career Opportunities</h2>
      <p>Explore job openings and employment opportunities shared for Bulacan Polytechnic College alumni.</p>
    </div>

    <div class="insights-hero-right">
      <button id="createToggleBtn" class="create-insight-btn">
        <i class="fas fa-plus"></i> Post a Job
      </button>
    </div>
  </div>

  <div id="formContainer" class="insight-compose-card" style="display:none;">
    <div class="insight-compose-head">
      <h3>Post a Job Opportunity</h3>
      <p>Share job openings and career opportunities for fellow alumni.</p>
    </div>

    <form id="postForm" enctype="multipart/form-data" class="insight-compose-form">
      <div class="compose-grid">
        <div>
          <label>Job Title</label>
          <input type="text" name="title" placeholder="Enter job title" required>
        </div>

        <div>
          <label>Category</label>
          <select name="type" required>
            <option value="">Select category</option>
            <option value="job">Job Posting</option>
          </select>
        </div>

        <div class="full">
          <label>Company / Organization</label>
          <input type="text" name="company" placeholder="Enter company or organization name" required>
        </div>

        <div class="full">
          <label>Job Description</label>
          <textarea name="description" rows="5" placeholder="Enter job description, qualifications, and other important details..." required></textarea>
        </div>

        <div class="full">
          <label>Job Poster / Image</label>
          <input type="file" name="image" accept="image/*" required>
        </div>
      </div>

      <div class="compose-actions">
        <button type="submit" class="publish-btn">
          <i class="fas fa-paper-plane"></i> Publish Job Post
        </button>
      </div>
    </form>
  </div>

  <div class="insights-toolbar">
    <div class="insights-search-wrap">
      <i class="fas fa-search"></i>
      <input type="text" id="insights-search-input" placeholder="Search job titles, companies, or opportunities...">
    </div>

    <div class="insights-chip-row">
      <button class="filter-chip active" data-filter="all">All Jobs</button>
      <button class="filter-chip" data-filter="job">Job Postings</button>
    </div>
  </div>

  <div class="insights-layout">
    <div class="insights-main">
      <div id="featuredInsightWrap"></div>

      <div id="emptyBox" class="empty-box" style="display:none;">
        <i class="fas fa-briefcase"></i>
        <h3>No job postings yet</h3>
        <p>Be the first to share a career opportunity for fellow alumni.</p>
      </div>

      <div id="insights-grid" class="insights-feed-grid"></div>
    </div>

    <aside class="insights-sidebar">
      <div class="insights-side-card">
        <h3>Posting Type</h3>
        <div class="side-tags">
          <span class="side-tag"><i class="fas fa-briefcase"></i> Job Vacancy</span>
          <span class="side-tag"><i class="fas fa-building"></i> Company Hiring</span>
          <span class="side-tag"><i class="fas fa-user-tie"></i> Career Opportunity</span>
        </div>
      </div>

      <div class="insights-side-card">
        <h3>My Job Posts</h3>
        <p class="side-muted">Manage the job opportunities you posted.</p>
        <div id="my-posts-list">
          <p style="font-size:13px; color:#888; margin:0;">No job posts yet.</p>
        </div>
      </div>
    </aside>
  </div>

</div>

<div class="insight-modal" id="insightModal" style="display:none;">
  <div class="insight-modal-box">
    <button class="insight-modal-close" id="closeInsightModal">&times;</button>

    <div class="insight-modal-image-wrap">
      <img id="modalInsightImage" src="" alt="Job Image">
    </div>

    <div class="insight-modal-content">
      <div class="insight-modal-topline">
        <div id="modalInsightBadge" class="insight-type-badge">JOB POSTING</div>
        <div id="modalInsightCompany" class="modal-company-chip" style="display:none;"></div>
      </div>

      <h3 id="modalInsightTitle">Job Title</h3>

      <div class="insight-modal-author-row">
        <div class="insight-modal-author">
          <img id="modalInsightAvatar" src="images/default.png" alt="Author">
          <div>
            <div id="modalInsightUser" class="modal-user-name">User</div>
            <div id="modalInsightDate" class="modal-post-date">Date</div>
          </div>
        </div>
      </div>

      <div class="insight-modal-divider"></div>

      <div class="insight-modal-body">
        <p id="modalInsightDescription" class="insight-modal-description"></p>
      </div>

      <div class="insight-modal-footer">
        <div class="insight-modal-footer-note">
          Posted through Career Opportunities
        </div>
        <button type="button" class="insight-modal-done-btn" id="closeInsightModalBottom">
          Close
        </button>
      </div>
    </div>
  </div>
</div>
`;

const communityHTML = `
<div class="community-wrapper">

    <div class="groups-list">
        <h3>Community Groups</h3>
        <div id="groupsContainer">Loading groups...</div>
    </div>

    <div class="chat-area">

        <div id="chatHeader" class="chat-header" style="display:none">
            <img id="chatGroupAvatar" class="avatar" src="images/default.png">
            <div>
                <div class="title" id="chatGroupName">Select a group</div>
                <div class="sub" id="chatGroupDesc">Join a group to start chatting</div>
            </div>
            <button id="leaveGroupBtn" class="join-btn" style="margin-left:auto; display:none;">Leave</button>
        </div>

        <div id="chatMessages" class="chat-messages">
            <p class="small-muted">No group selected.</p>
        </div>

        <div id="composerWrap" style="display:none;">
            <form id="composerForm" class="composer" enctype="multipart/form-data">
                <input type="text" id="messageInput" placeholder="Write a message..." required>
                <button type="submit" class="send"><i class="fas fa-paper-plane"></i> Send</button>
            </form>
        </div>

    </div>
</div>
`;

const knowMoreHTML = `
<section class="about-system-page">

  <style>
    .developers-title{
      text-align:center;
      margin-top:40px;
    }

    .developers-grid{
      display:grid;
      grid-template-columns:repeat(6, 1fr);
      gap:20px;
      margin-top:25px;
      align-items:stretch;
    }

    .developer-card{
      grid-column:span 2;
      background:#fff;
      border:1px solid #e5e5e5;
      border-radius:16px;
      padding:24px 20px;
      text-align:center;
      box-shadow:0 6px 18px rgba(0,0,0,0.08);
    }

    .developer-card.dev-4{
      grid-column:2 / span 2;
    }

    .developer-card.dev-5{
      grid-column:4 / span 2;
    }

    .developer-photo{
      width:100px;
      height:100px;
      border-radius:50%;
      overflow:hidden;
      margin:0 auto 15px;
      border:3px solid #175515;
      background:#f5f5f5;
    }

    .developer-photo img{
      width:100%;
      height:100%;
      object-fit:cover;
      display:block;
    }

    .developer-name{
      margin-bottom:6px;
      color:#175515;
      font-weight:700;
    }

    .developer-role{
      font-weight:600;
      color:#175515;
      margin-bottom:10px;
    }

    @media (max-width: 992px){
      .developers-grid{
        grid-template-columns:repeat(2, 1fr);
      }

      .developer-card{
        grid-column:span 1 !important;
      }
    }

    @media (max-width: 600px){
      .developers-grid{
        grid-template-columns:1fr;
      }
    }
  </style>

  <div class="about-hero">
    <h2>About the Alumni Information & Graduation Data Monitoring System</h2>
    <p class="about-sub">
      A centralized platform that helps alumni stay connected, keep profiles updated, and support institutional tracking of graduate outcomes.
    </p>
  </div>

  <div class="about-grid">
    <div class="about-card">
      <h3>Overview</h3>
      <p>
        The Alumni Information & Graduation Data Monitoring System is designed to serve as a dedicated digital platform for Bulacan Polytechnic College alumni.
        It allows graduates to maintain updated profiles, reconnect with fellow alumni, and engage with a growing professional community.
      </p>
    </div>

    <div class="about-card">
      <h3>Key Features</h3>
      <ul>
        <li>Alumni registration and secure account access</li>
        <li>Profile management and public profile posting</li>
        <li>Explore Alumni for connection and networking</li>
        <li>Alumni Insights for success stories, achievements, and job opportunities</li>
        <li>Community Groups for communication and collaboration</li>
      </ul>
    </div>

    <div class="about-card">
      <h3>Purpose & Value</h3>
      <p>
        This system helps the institution monitor graduate information while also giving alumni a space to stay connected and visible.
        It supports career networking, alumni engagement, and data collection that may help the college understand graduate outcomes and employment trends.
      </p>
    </div>

    <div class="about-card">
      <h3>Data & Privacy</h3>
      <p>
        The platform respects user privacy by allowing alumni to control which profile details are shown publicly.
        Sensitive account-related actions such as login, password updates, verification, and profile visibility are handled through protected system processes.
      </p>
    </div>
  </div>

  <div class="developers-title">
    <h2>Developers</h2>
    <p class="about-sub">
      Meet the team behind the Alumni Information & Graduation Data Monitoring System.
    </p>
  </div>

  <div class="developers-grid">
    <div class="developer-card dev-1">
      <div class="developer-photo">
        <img src="uploads/justinedev.png" alt="Developer 1">
      </div>
      <h3 class="developer-name">Justine Rose Enriquez</h3>
      <p class="developer-role">Technical Writer</p>
      <p></p>
    </div>

    <div class="developer-card dev-2">
      <div class="developer-photo">
        <img src="uploads/ronadev.png" alt="Developer 2">
      </div>
      <h3 class="developer-name">Rona Mae Springael</h3>
      <p class="developer-role">Technical Writer</p>
      <p></p>
    </div>

    <div class="developer-card dev-3">
      <div class="developer-photo">
        <img src="uploads/carlosdev.png" alt="Developer 3">
      </div>
      <h3 class="developer-name">Carlos Miguel Bustos</h3>
      <p class="developer-role">Programmer</p>
      <p></p>
    </div>

    <div class="developer-card dev-4">
      <div class="developer-photo">
        <img src="uploads/iandev.png" alt="Developer 4">
      </div>
      <h3 class="developer-name">Ian Celson Tan</h3>
      <p class="developer-role">Programmer</p>
      <p></p>
    </div>

    <div class="developer-card dev-5">
      <div class="developer-photo">
        <img src="uploads/amieldev.png" alt="Developer 5">
      </div>
      <h3 class="developer-name">Amiel Azares</h3>
      <p class="developer-role">System Analyst</p>
      <p></p>
    </div>
  </div>

  <div class="about-cta">
    <h3>Get Started</h3>
    <p></p>
    <div class="about-actions">
      <button class="about-btn" id="about-go-register">Register</button>
      <button class="about-btn outline" id="about-go-login">Login</button>
    </div>
  </div>
</section>
`;


function renderNotificationInbox() {
  const box = document.getElementById("notifInboxList");
  if (!box) return;

  fetch("get_all_notifications.php")
    .then(res => res.json())
    .then(items => {
      if (!items || items.length === 0) {
        box.innerHTML = `<div class="notif-empty">No notifications yet.</div>`;
        return;
      }

      box.innerHTML = items.map(item => `
        <div class="notif-item" style="${item.is_read == 0 ? 'background:#f8fff8;' : ''}">
          <div class="notif-icon">
            <i class="fas fa-envelope"></i>
          </div>
          <div class="notif-content">
            <div class="notif-title">${item.message}</div>
            <div class="notif-time">${formatNotifTime(item.created_at)}</div>
            <div style="margin-top:6px;font-size:12px;color:${item.is_read == 0 ? '#175515' : '#7a857a'};">
              ${item.is_read == 0 ? 'Unread' : 'Read'}
            </div>
          </div>
        </div>
      `).join("");
    })
    .catch(err => {
      box.innerHTML = `<div class="notif-empty">Failed to load inbox.</div>`;
    });
}

function attachNotificationInboxEvents() {
  const openBtn = document.getElementById("openNotifInboxBtn");
  const modal = document.getElementById("notifInboxModal");
  const closeBtn = document.getElementById("notifInboxCloseBtn");

  if (openBtn && !openBtn.dataset.bound) {
    openBtn.dataset.bound = "1";
    openBtn.addEventListener("click", function() {
      modal.classList.add("show");
      modal.setAttribute("aria-hidden", "false");
      renderNotificationInbox();
    });
  }

  if (closeBtn && !closeBtn.dataset.bound) {
    closeBtn.dataset.bound = "1";
    closeBtn.addEventListener("click", function() {
      modal.classList.remove("show");
      modal.setAttribute("aria-hidden", "true");
    });
  }

  if (modal && !modal.dataset.bound) {
    modal.dataset.bound = "1";
    modal.addEventListener("click", function(e) {
      if (e.target === modal) {
        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");
      }
    });
  }
}



function renderPage(html, footerMode, afterSwap, skipExit) {
  const footer = document.getElementById("main-footer");
  if (footer) {
    footer.style.display = (footerMode === "show") ? "block" : "none";
  }

  mainContent.classList.remove("page-enter");

  if (skipExit) {
    mainContent.innerHTML = html;
    mainContent.classList.add("page-enter");
    if (typeof afterSwap === "function") afterSwap();
    return;
  }

  mainContent.classList.add("page-exit");

  setTimeout(() => {
    mainContent.innerHTML = html;
    mainContent.classList.remove("page-exit");
    mainContent.classList.add("page-enter");

    if (typeof afterSwap === "function") afterSwap();
  }, 180);
}

document.addEventListener("click", function(e){
  if (e.target && e.target.id === "header-register") {
    mainContent.innerHTML = knowMoreHTML;
    hideFooter();

    const reg = document.getElementById("about-go-register");
    const log = document.getElementById("about-go-login");

    if (reg) {
      reg.addEventListener("click", () => {
        openAuthModal(createHTML, () => {
          attachCreateEvents();
        });
      });
    }

    if (log) {
      log.addEventListener("click", () => {
        openAuthModal(profileHTML, () => {
          attachProfileEvents();
          loginCaptchaWidgetId = null;
          setTimeout(renderLoginRecaptcha, 100);
        });
      });
    }
  }
});

function activateFilters() {
  const buttons = document.querySelectorAll(".filter-chip");

  buttons.forEach(btn => {
    btn.addEventListener("click", () => {
      buttons.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      const filterType = btn.dataset.filter;
      const cards = document.querySelectorAll(".insight-feed-card");
      const featuredCard = document.querySelector(".featured-insight-card");
      const emptyBox = document.getElementById("emptyBox");

      let visibleCount = 0;

      cards.forEach(card => {
        const cardType = card.dataset.type;

        if (filterType === "all" || filterType === cardType) {
          card.style.display = "flex";
          visibleCount++;
        } else {
          card.style.display = "none";
        }
      });

      if (featuredCard) {
        const featuredType = featuredCard.dataset.type;
        featuredCard.style.display = (filterType === "all" || filterType === featuredType) ? "grid" : "none";
      }

      emptyBox.style.display = visibleCount === 0 && (!featuredCard || featuredCard.style.display === "none") ? "block" : "none";
    });
  });
}

function activateSearch() {
  const input = document.getElementById("insights-search-input");
  const emptyBox = document.getElementById("emptyBox");

  if (!input) return;

  input.addEventListener("keyup", () => {
    const term = input.value.toLowerCase().trim();
    const cards = document.querySelectorAll(".insight-feed-card");
    const featuredCard = document.querySelector(".featured-insight-card");

    let visibleCount = 0;

    cards.forEach(card => {
      const text = card.innerText.toLowerCase();
      const match = text.includes(term);
      card.style.display = match ? "flex" : "none";
      if (match) visibleCount++;
    });

    if (featuredCard) {
      const featuredText = featuredCard.innerText.toLowerCase();
      featuredCard.style.display = featuredText.includes(term) ? "grid" : "none";
    }

    emptyBox.style.display = visibleCount === 0 && (!featuredCard || featuredCard.style.display === "none") ? "block" : "none";
  });
}

document.getElementById("loginBtn").addEventListener("click", () => {
  if (isUserLoggedIn()) return;

  openAuthModal(profileHTML, () => {
    attachProfileEvents();
    setTimeout(renderLoginRecaptcha, 100);
  });
});

document.getElementById("registerBtn").addEventListener("click", () => {
  openAuthModal(createHTML, () => {
    attachCreateEvents();
  });
});

function formatMonthYear(value) {
  if (!value) return "";
  const match = String(value).match(/^(\d{4})-(\d{2})/);
  if (!match) return value;
  const year = match[1];
  const month = parseInt(match[2], 10);
  const monthNames = [
    "January","February","March","April","May","June",
    "July","August","September","October","November","December"
  ];
  return monthNames[month - 1] ? monthNames[month - 1] + " " + year : value;
}

function toMonthInputValue(value) {
  if (!value) return "";
  const match = String(value).match(/^(\d{4})-(\d{2})/);
  return match ? match[1] + "-" + match[2] : "";
}

function calculateExperienceFromMonth(monthValue) {
  if (!monthValue || !/^\d{4}-\d{2}$/.test(String(monthValue))) return '';

  const parts = String(monthValue).split('-');
  const startYear = parseInt(parts[0], 10);
  const startMonth = parseInt(parts[1], 10) - 1;

  const today = new Date();
  const currentYear = today.getFullYear();
  const currentMonth = today.getMonth();

  let totalMonths = (currentYear - startYear) * 12 + (currentMonth - startMonth);

  if (totalMonths < 0) return '';

  const years = Math.floor(totalMonths / 12);
  const months = totalMonths % 12;

  if (years === 0 && months === 0) return '0 months';
  if (years === 0) return months === 1 ? '1 month' : months + ' months';
  if (months === 0) return years === 1 ? '1 year' : years + ' years';

  return (years === 1 ? '1 year' : years + ' years') + ', ' + (months === 1 ? '1 month' : months + ' months');
}

function syncExperienceFromDateStarted() {
  const experienceEl = document.getElementById('edit-experience');
  if (!experienceEl) return;

  experienceEl.value = calculateExperienceFromMonth(getDateStartedValue());
}

function updateEmploymentFieldState() {
  const statusEl = document.getElementById('edit-employment-status');
  if (!statusEl) return;

  const companyEl = document.getElementById('edit-company');
  const companyAddressEl = document.getElementById('edit-company-address');
  const dateStartedMonthEl = document.getElementById('edit-date-started-month');
  const dateStartedYearEl = document.getElementById('edit-date-started-year');
  const roleEl = document.getElementById('edit-role');
  const jobEl = document.getElementById('edit-job');
  const experienceEl = document.getElementById('edit-experience');
  const salaryEl = document.getElementById('edit-salary');

  const unemploymentReasonEl = document.getElementById('edit-unemployment-reason');
  const lookingForWorkEl = document.getElementById('edit-looking-for-work');
  const pursuingFurtherStudiesEl = document.getElementById('edit-pursuing-further-studies');

  const isUnemployed = statusEl.value === 'Unemployed' || statusEl.value === '';

  [companyEl, companyAddressEl, dateStartedMonthEl, dateStartedYearEl, roleEl, jobEl, experienceEl, salaryEl].forEach(el => {
    if (!el) return;
    el.disabled = isUnemployed;
  });

  [unemploymentReasonEl, lookingForWorkEl, pursuingFurtherStudiesEl].forEach(el => {
    if (!el) return;
    el.disabled = !isUnemployed;
  });

  if (companyEl) companyEl.required = !isUnemployed;
  if (companyAddressEl) companyAddressEl.required = false;
  if (dateStartedMonthEl) dateStartedMonthEl.required = !isUnemployed;
  if (dateStartedYearEl) dateStartedYearEl.required = !isUnemployed;
  if (roleEl) roleEl.required = !isUnemployed;
  if (jobEl) jobEl.required = !isUnemployed;
  if (experienceEl) experienceEl.required = !isUnemployed;
  if (salaryEl) salaryEl.required = false;

  if (unemploymentReasonEl) unemploymentReasonEl.required = isUnemployed;
  if (lookingForWorkEl) lookingForWorkEl.required = false;
  if (pursuingFurtherStudiesEl) pursuingFurtherStudiesEl.required = false;

  if (isUnemployed) {
    if (companyEl) companyEl.value = '';
    if (companyAddressEl) companyAddressEl.value = '';
    if (dateStartedMonthEl) dateStartedMonthEl.value = '';
    if (dateStartedYearEl) dateStartedYearEl.value = '';
    if (roleEl) roleEl.value = '';
    if (jobEl) jobEl.value = '';
    if (experienceEl) experienceEl.value = '';
    if (salaryEl) salaryEl.value = '';
  } else {
    if (unemploymentReasonEl) unemploymentReasonEl.value = '';
    if (lookingForWorkEl) lookingForWorkEl.value = '';
    if (pursuingFurtherStudiesEl) pursuingFurtherStudiesEl.value = '';
    syncExperienceFromDateStarted();
  }
}

document.addEventListener('click', function (e) {
  const target = e.target;
  
  if (e.target.classList.contains('toggle-pass')) {
    const id = e.target.getAttribute('data-target');
    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";
        e.target.classList.remove("fa-eye");
        e.target.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        e.target.classList.remove("fa-eye-slash");
        e.target.classList.add("fa-eye");
    }
  }

  if (target && target.id === 'publish-profile-btn') {
    const btn = document.getElementById("publish-profile-btn");
    const isPublished = btn && btn.dataset.published === "1";

    if (isPublished) {
        document.getElementById('unpostModal').style.display = 'flex';
    } else {
        document.getElementById('privacyModal').style.display = 'flex';
    }
    return;
  }

  if (target && target.id === 'cancelPublish') {
    document.getElementById('privacyModal').style.display = 'none';
    return;
  }

  if (target && target.id === 'confirmPublish') {
    const btn = document.getElementById("publish-profile-btn");

    if (!document.getElementById('agreeCheck').checked) {
        alert("You must agree to the Privacy & Terms.");
        return;
    }

    fetch('publish_profile.php', { method: "POST" })
        .then(r => r.text())
        .then(res => {
            res = res.trim();

            if (res === "published") {
                alert("Your profile is now visible in Explore Profiles!");
                if (btn) {
                    btn.textContent = "UNPOST FROM PUBLIC";
                    btn.dataset.published = "1";
                }
                document.getElementById('privacyModal').style.display = 'none';
            }
            else if (res === "no_session") {
                alert("Session expired. Please login again.");
            }
            else {
                alert("Error: " + res);
            }
        });

    return;
  }

  if (target && target.id === 'cancelUnpost') {
    document.getElementById('unpostModal').style.display = 'none';
    return;
  }

  if (target && target.id === 'confirmUnpost') {
    const btn = document.getElementById("publish-profile-btn");

    fetch('publish_profile.php', { method: "POST" })
        .then(r => r.text())
        .then(res => {
            res = res.trim();

            if (res === "unpublished") {
                alert("Your profile has been removed from Explore Profiles.");
                if (btn) {
                    btn.textContent = "POST TO PUBLIC";
                    btn.dataset.published = "0";
                }
                document.getElementById('unpostModal').style.display = 'none';
                document.getElementById("agreeCheck").checked = false;
            }
            else if (res === "no_session") {
                alert("Session expired. Please login again.");
            }
            else {
                alert("Error: " + res);
            }
        });

    return;
  }

if (target && target.closest('#open-edit-form')) {
  const safeText = id => {
    const el = document.getElementById(id);
    if (!el) return '';
    const txt = el.textContent.trim();
    return txt === '—' ? '' : txt;
  };

  document.getElementById('edit-name').value = safeText('name-text');
  document.getElementById('edit-email').value = safeText('email-text');
  document.getElementById('edit-phone').value = safeText('phone-text');
  document.getElementById('edit-address').value = safeText('address-text');
  populateBirthYears();
  setBirthDateValue(safeText('birth_date-text'));

  document.getElementById('edit-program').value = safeText('program-text');
  document.getElementById('edit-year').value = safeText('year-text');
  document.getElementById('edit-campus').value = safeText('campus-text');

  document.getElementById('edit-employment-status').value = safeText('employment-text');
  document.getElementById('edit-company').value = safeText('company-text');
  document.getElementById('edit-company-address').value = safeText('company-address-text');

  const graduatedYear = safeText('year-text');
  populateDateStartedYears(graduatedYear);

  const dateStartedTextEl = document.getElementById('date-started-text');
  setDateStartedValue(dateStartedTextEl ? (dateStartedTextEl.dataset.raw || '') : '');

  document.getElementById('edit-role').value = safeText('role-text');

  const savedJob = safeText('job-text');
const savedOtherJob = (window.currentProfileData && window.currentProfileData.other_job_title)
  ? window.currentProfileData.other_job_title.trim()
  : '';
  const jobSelect = document.getElementById('edit-job');
  const jobOther = document.getElementById('edit-job-other');

  if (jobSelect) {
  const exists = Array.from(jobSelect.options).some(opt => opt.value === savedJob);

  if (savedJob === 'Others') {
    jobSelect.value = 'Others';

    if (jobOther) {
      jobOther.style.display = 'block';
      jobOther.value = savedOtherJob;
    }
  } else if (exists) {
    jobSelect.value = savedJob;

    if (jobOther) {
      jobOther.style.display = 'none';
      jobOther.value = '';
    }
  } else if (savedJob) {
    jobSelect.value = 'Others';

    if (jobOther) {
      jobOther.style.display = 'block';
      jobOther.value = savedOtherJob || savedJob;
    }
  } else {
    jobSelect.value = '';

    if (jobOther) {
      jobOther.style.display = 'none';
      jobOther.value = '';
    }
  }
}

  document.getElementById('edit-experience').value =
    calculateExperienceFromMonth(getDateStartedValue()) || safeText('experience-text');

  document.getElementById('edit-salary').value = safeText('salary-text');

  updateEmploymentFieldState();
  syncExperienceFromDateStarted();

  document.getElementById('edit-profile-popup').classList.add('show');
  return;
}

  if (target && target.id === 'cancel-edit-profile') {
    document.getElementById('edit-profile-popup').classList.remove('show');
    return;
  }

  if (target && target.id === 'save-edit-profile') {
  const phone = document.getElementById('edit-phone').value.trim();
  const employmentStatus = document.getElementById('edit-employment-status').value;
  const dateStarted = getDateStartedValue();
  const birthDate = getBirthDateValue();
  const age = calculateAgeFromBirthDate(birthDate);

  if (phone && !/^\d{11}$/.test(phone)) {
    alert('Phone number must be exactly 11 digits.');
    return;
  }

  if (!employmentStatus) {
    alert('Please select employment status.');
    return;
  }

  if (employmentStatus !== 'Unemployed') {
    syncExperienceFromDateStarted();

    if (
      !document.getElementById('edit-company').value.trim() ||
      !dateStarted ||
      !document.getElementById('edit-role').value ||
      !(
        document.getElementById('edit-job').value &&
        (
          document.getElementById('edit-job').value !== 'Others' ||
          document.getElementById('edit-job-other').value.trim()
        )
      ) ||
      !document.getElementById('edit-experience').value
    ) {
      alert('Please complete all required employment details: company, date started, employment type, job title, and experience.');
      return;
    }
  }

  const formData = new FormData();

  formData.append('name', document.getElementById('edit-name').value.trim());
  formData.append('email', document.getElementById('edit-email').value.trim());
  formData.append('phone', phone);
  formData.append('address', document.getElementById('edit-address').value.trim());

  formData.append('birth_date', birthDate);
  formData.append('age', age);
  formData.append('civil_status', document.getElementById('edit-civil-status').value);

  formData.append('program', document.getElementById('edit-program').value);
  formData.append('year', document.getElementById('edit-year').value);
  formData.append('campus', document.getElementById('edit-campus').value);

  formData.append('employment_status', employmentStatus);
  formData.append('time_before_first_job', document.getElementById('edit-time-before-first-job').value);
  formData.append('unemployment_reason', document.getElementById('edit-unemployment-reason').value);
  formData.append('looking_for_work', document.getElementById('edit-looking-for-work').value);
  formData.append('pursuing_further_studies', document.getElementById('edit-pursuing-further-studies').value);

  if (employmentStatus === 'Unemployed') {
    formData.append('company', '');
    formData.append('company_address', '');
    formData.append('date_started', '');
    formData.append('role', '');
formData.append('job', '');
formData.append('other_job_title', '');
formData.append('experience', '');
    formData.append('salary', '');
  } else {
    formData.append('company', document.getElementById('edit-company').value.trim());
    formData.append('company_address', document.getElementById('edit-company-address').value.trim());
    formData.append('date_started', dateStarted);
    formData.append('role', document.getElementById('edit-role').value);

    const selectedJob = document.getElementById('edit-job').value;
const otherJob = document.getElementById('edit-job-other').value.trim();

formData.append('job', selectedJob);
formData.append('other_job_title', selectedJob === 'Others' ? otherJob : '');

    formData.append('experience', document.getElementById('edit-experience').value);
    formData.append('salary', document.getElementById('edit-salary').value);
  }

  fetch('save_profile.php', {
    method: 'POST',
    body: formData
  })
  .then(r => r.text())
  .then(data => {
    if (data.trim() === 'success') {
      document.getElementById('edit-profile-popup').classList.remove('show');
      alert('Profile updated successfully!');
      localStorage.setItem("afterRefreshGoProfile", "1");
      location.reload();
    } else {
      alert('Error saving profile: ' + data);
    }
  })
  .catch(err => {
    alert('Network error: ' + err);
  });

  return;
}

  if (target && target.id === 'save-password-btn') {
    const current = (document.getElementById('current-password').value || '').trim();
    const newPass = (document.getElementById('new-password').value || '').trim();
    const confirmPass = (document.getElementById('confirm-password').value || '').trim();

    if (!current || !newPass || !confirmPass) {
      alert('Please fill in all fields.');
      return;
    }
    if (newPass !== confirmPass) {
      alert('New password and Confirm password do not match!');
      return;
    }

    const fd = new FormData();
    fd.append('currentPassword', current);
    fd.append('newPassword', newPass);

    fetch('update_password.php', { method: 'POST', body: fd })
      .then(r => r.text())
      .then(resp => {
        if (resp.trim() === 'success') {
          alert('Password changed successfully. Please login again.');

          localStorage.removeItem('isLoggedIn');
          fetch('logout.php');

          updateHeaderUserInfo();
          updateHeaderProfileVisibility();

          mainContent.innerHTML = profileHTML;
          attachProfileEvents();
        }
        else if (resp.trim() === 'incorrect') {
          alert('Current password is incorrect!');
        } else if (resp.trim() === 'no_session') {
          alert('You are not logged in!');
        } else {
          alert('Error: ' + resp);
        }
      })
      .catch(err => alert('Network error: ' + err));

    return;
  }

  if (target && target.classList && target.classList.contains('tab')) {
    const tab = target.getAttribute('data-tab');
    const myProfileWrap = target.closest(".my-profile-container");
    if (!myProfileWrap) return;

    myProfileWrap.querySelectorAll('.tab').forEach(btn => btn.classList.remove('active'));
    target.classList.add('active');

    const pv = document.getElementById('profile-view-section');
    const cp = document.getElementById('change-password-section');

    if (tab === 'password') {
      if (pv) pv.style.display = 'none';
      if (cp) cp.style.display = 'block';
    } else if (tab === 'profile') {
      if (pv) pv.style.display = 'block';
      if (cp) cp.style.display = 'none';
    }

    return;
  }
});

document.addEventListener('input', function(e){
  if (e.target && e.target.id === 'edit-phone') {
    e.target.value = e.target.value.replace(/\D/g, '').slice(0, 11);
  }
});

document.addEventListener('change', function(e){
  if (e.target && e.target.id === 'edit-employment-status') {
    updateEmploymentFieldState();
  }

  if (
  e.target &&
  (
    e.target.id === 'edit-birth-month' ||
    e.target.id === 'edit-birth-day' ||
    e.target.id === 'edit-birth-year'
  )
) {
  const monthEl = document.getElementById('edit-birth-month');
  const dayEl = document.getElementById('edit-birth-day');
  const yearEl = document.getElementById('edit-birth-year');
  const ageEl = document.getElementById('edit-age');

  if (monthEl && yearEl) {
    populateBirthDays(yearEl.value, monthEl.value);
  }

  if (ageEl) {
    ageEl.value = calculateAgeFromBirthDate(getBirthDateValue());
  }
}

  if (e.target && (e.target.id === 'edit-date-started-month' || e.target.id === 'edit-date-started-year')) {
    syncExperienceFromDateStarted();
  }

  if (e.target && e.target.id === 'edit-job') {
    const otherInput = document.getElementById('edit-job-other');
    if (!otherInput) return;

    if (e.target.value === 'Others') {
      otherInput.style.display = 'block';
    } else {
      otherInput.style.display = 'none';
      otherInput.value = '';
    }
  }
});

function refreshToProfile() {
  localStorage.setItem("lastPage", "profile");
  location.reload();
}

function loadProfile() {
  const fields = [
    'name','email','phone','address',
    'birth_date','age','civil_status',
    'program','year','campus',
    'company','company_address',
    'date_started','employment_status','role',
    'job','other_job_title','experience','salary',
    'time_before_first_job',
    'unemployment_reason',
    'looking_for_work',
    'pursuing_further_studies',
    'facebook','linkedin'
  ];

  fetch('get_profile.php')
    .then(res => res.json())
    .then(data => {
        window.currentProfileData = data || {};
      fields.forEach(f => {
        let id = f + '-text';
        if (f === 'company_address') id = 'company-address-text';
        if (f === 'date_started') id = 'date-started-text';
        if (f === 'employment_status') id = 'employment-text';
        if (f === 'salary') id = 'salary-text';

        const el = document.getElementById(id);
        if (el) {
          if (f === 'date_started') {
            const rawDate = (data && data[f] && String(data[f]).trim() !== '') ? String(data[f]).trim() : '';
            el.textContent = rawDate ? formatMonthYear(rawDate) : '—';
            el.dataset.raw = rawDate;
          } else if (f === 'birth_date') {
            const rawBirthDate = (data && data[f] && String(data[f]).trim() !== '') ? String(data[f]).trim() : '';
            el.textContent = rawBirthDate ? rawBirthDate : '—';
          } else {
  if (f === 'job') {
    const jobValue = data && data.job ? String(data.job).trim() : '';
    const otherJobValue = data && data.other_job_title ? String(data.other_job_title).trim() : '';

    if (jobValue === 'Others' && otherJobValue !== '') {
      el.textContent = otherJobValue;
    } else {
      el.textContent = jobValue !== '' ? jobValue : '—';
    }
  } else {
    el.textContent = (data && data[f] && String(data[f]).trim() !== '') ? data[f] : '—';
  }
}
        }
      });

      const mainName = document.getElementById('profile-main-name');
      if (mainName) {
        mainName.textContent = (data && data.name && data.name.trim() !== '') ? data.name : 'My Information';
      }

      const pic = document.getElementById('profile-pic-img');
      if (pic) {
        pic.src = (data && data.profile_pic) ? data.profile_pic : 'images/default.png';
      }

      const socialList = document.getElementById("profile-social-list");
      if (socialList) {
        const socials = [
          { icon: 'fab fa-facebook-f', label: 'Facebook', value: data.facebook || '' },
          { icon: 'fab fa-linkedin-in', label: 'LinkedIn', value: data.linkedin || '' }
        ];

        const visibleSocials = socials.filter(item => String(item.value).trim() !== '');

        if (visibleSocials.length === 0) {
          socialList.innerHTML = `
            <div class="profile-social-empty">
              No social media links added yet.
            </div>
          `;
        } else {
          socialList.innerHTML = visibleSocials.map(item => `
            <a href="${item.value}" target="_blank" class="profile-social-item">
              <i class="${item.icon}"></i>
              <span>${item.label}</span>
            </a>
          `).join('');
        }
      }

      const btn = document.getElementById("publish-profile-btn");
      if (btn && data) {
        if (parseInt(data.is_published) === 1) {
          btn.textContent = "UNPOST FROM PUBLIC";
          btn.dataset.published = "1";
        } else {
          btn.textContent = "POST TO PUBLIC";
          btn.dataset.published = "0";
        }
      }
    })
    .catch(err => {
      console.warn('Could not load profile:', err);
    });

  const uploadBtn = document.getElementById('upload-photo-btn');
  const uploadInput = document.getElementById('upload-photo-input');

  if (uploadBtn && uploadInput && !uploadBtn.dataset.bound) {
    uploadBtn.dataset.bound = "1";

    uploadBtn.addEventListener('click', e => {
      e.preventDefault();
      uploadInput.click();
    });

    uploadInput.addEventListener('change', () => {
      const file = uploadInput.files[0];
      if (file) {
        const formData = new FormData();
        formData.append('profile_pic', file);

        fetch('upload_photo.php', {
          method: 'POST',
          body: formData
        })
        .then(r => r.text())
        .then(resp => {
          if (resp.trim() === 'success') {
            alert('Photo uploaded!');
            document.getElementById('profile-pic-img').src = 'uploads/' + file.name;
            localStorage.setItem("afterRefreshGoProfile", "1");
            refreshToProfile();
          } else {
            alert(resp);
          }
        }).catch(e => {
          alert('Error uploading photo.');
          console.error(e);
        });
      }
    });
  }
}

function attachSocialLinkEvents() {
  const openBtn = document.getElementById("open-social-links-btn");
  const popup = document.getElementById("social-links-popup");
  const cancelBtn = document.getElementById("cancel-social-links");
  const saveBtn = document.getElementById("save-social-links");
  const fbInput = document.getElementById("social-facebook-input");
  const liInput = document.getElementById("social-linkedin-input");

  if (!popup) return;

  if (openBtn && !openBtn.dataset.bound) {
    openBtn.dataset.bound = "1";
    openBtn.addEventListener("click", () => {
      fetch("get_profile.php")
        .then(res => res.json())
        .then(data => {
          if (fbInput) fbInput.value = data.facebook || "";
          if (liInput) liInput.value = data.linkedin || "";
          popup.classList.add("show");
          popup.setAttribute("aria-hidden", "false");
        })
        .catch(err => {
          alert("Failed to load social links.");
          console.error(err);
        });
    });
  }

  if (cancelBtn && !cancelBtn.dataset.bound) {
    cancelBtn.dataset.bound = "1";
    cancelBtn.addEventListener("click", () => {
      popup.classList.remove("show");
      popup.setAttribute("aria-hidden", "true");
    });
  }

  if (!popup.dataset.bound) {
    popup.dataset.bound = "1";
    popup.addEventListener("click", function(e) {
      if (e.target === popup) {
        popup.classList.remove("show");
        popup.setAttribute("aria-hidden", "true");
      }
    });
  }

  if (saveBtn && !saveBtn.dataset.bound) {
    saveBtn.dataset.bound = "1";
    saveBtn.addEventListener("click", () => {
      const facebook = fbInput ? fbInput.value.trim() : "";
      const linkedin = liInput ? liInput.value.trim() : "";

      const formData = new FormData();
      formData.append("facebook", facebook);
      formData.append("linkedin", linkedin);

      fetch("save_profile.php", {
        method: "POST",
        body: formData
      })
      .then(r => r.text())
      .then(resp => {
        if (resp.trim() === "success") {
  popup.classList.remove("show");
  popup.setAttribute("aria-hidden", "true");
  loadProfile();
  loadFeatureAccess();
  updateNavFeatureIndicators();
  alert("Social media links updated successfully!");
} else {
          alert("Error saving links: " + resp);
        }
      })
      .catch(err => {
        alert("Network error: " + err);
      });
    });
  }
}

function populateDateStartedYears(startYear) {
  const yearEl = document.getElementById('edit-date-started-year');
  if (!yearEl) return;

  yearEl.innerHTML = '<option value="">Select Year</option>';

  const currentYear = new Date().getFullYear();
  let minYear = parseInt(startYear, 10);

  if (isNaN(minYear) || minYear < 1900) {
    minYear = 1970;
  }

  if (minYear > currentYear) {
    minYear = currentYear;
  }

  for (let y = currentYear; y >= minYear; y--) {
    const opt = document.createElement('option');
    opt.value = String(y);
    opt.textContent = String(y);
    yearEl.appendChild(opt);
  }
}

function getDateStartedValue() {
  const monthEl = document.getElementById('edit-date-started-month');
  const yearEl = document.getElementById('edit-date-started-year');

  if (!monthEl || !yearEl) return '';
  if (!monthEl.value || !yearEl.value) return '';

  return yearEl.value + '-' + monthEl.value;
}

function populateBirthYears() {
  const yearEl = document.getElementById('edit-birth-year');
  if (!yearEl) return;

  yearEl.innerHTML = '<option value="">Select Year</option>';

  const currentYear = new Date().getFullYear();

  for (let y = currentYear; y >= 1950; y--) {
    const opt = document.createElement('option');
    opt.value = String(y);
    opt.textContent = String(y);
    yearEl.appendChild(opt);
  }
}

function populateBirthDays(selectedYear = '', selectedMonth = '') {
  const dayEl = document.getElementById('edit-birth-day');
  if (!dayEl) return;

  const currentDay = dayEl.value;

  dayEl.innerHTML = '<option value="">Select Day</option>';

  let daysInMonth = 31;

  if (selectedYear && selectedMonth) {
    daysInMonth = new Date(parseInt(selectedYear, 10), parseInt(selectedMonth, 10), 0).getDate();
  }

  for (let d = 1; d <= daysInMonth; d++) {
    const val = String(d).padStart(2, '0');
    const opt = document.createElement('option');
    opt.value = val;
    opt.textContent = d;
    dayEl.appendChild(opt);
  }

  if (currentDay && [...dayEl.options].some(opt => opt.value === currentDay)) {
    dayEl.value = currentDay;
  }
}

function getBirthDateValue() {
  const monthEl = document.getElementById('edit-birth-month');
  const dayEl = document.getElementById('edit-birth-day');
  const yearEl = document.getElementById('edit-birth-year');

  if (!monthEl || !dayEl || !yearEl) return '';
  if (!monthEl.value || !dayEl.value || !yearEl.value) return '';

  return yearEl.value + '-' + monthEl.value + '-' + dayEl.value;
}

function setBirthDateValue(value) {
  const monthEl = document.getElementById('edit-birth-month');
  const dayEl = document.getElementById('edit-birth-day');
  const yearEl = document.getElementById('edit-birth-year');

  if (!monthEl || !dayEl || !yearEl) return;

  populateBirthYears();

  if (!value || !/^\d{4}-\d{2}-\d{2}$/.test(value)) {
    monthEl.value = '';
    yearEl.value = '';
    populateBirthDays();
    dayEl.value = '';
    return;
  }

  const parts = value.split('-');
  yearEl.value = parts[0];
  monthEl.value = parts[1];
  populateBirthDays(parts[0], parts[1]);
  dayEl.value = parts[2];
}

function setDateStartedValue(value) {
  const monthEl = document.getElementById('edit-date-started-month');
  const yearEl = document.getElementById('edit-date-started-year');

  if (!monthEl || !yearEl) return;

  if (!value || !/^\d{4}-\d{2}/.test(value)) {
    monthEl.value = '';
    yearEl.value = '';
    return;
  }

  const parts = value.substring(0, 7).split('-');
  yearEl.value = parts[0];
  monthEl.value = parts[1];
}

function calculateAgeFromBirthDate(birthDate) {
  if (!birthDate) return '';

  const today = new Date();
  const bday = new Date(birthDate);

  if (isNaN(bday.getTime())) return '';

  let age = today.getFullYear() - bday.getFullYear();
  const monthDiff = today.getMonth() - bday.getMonth();

  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < bday.getDate())) {
    age--;
  }

  return age >= 0 ? String(age) : '';
}

function attachProfileEvents() {
  const createBtn = document.getElementById('show-create');
  const loginForm = document.getElementById('login-form');
  const recoveryLink = document.getElementById("open-recovery");
  

  if (recoveryLink) {
    recoveryLink.addEventListener("click", (e) => {
      e.preventDefault();
      renderAuth(recoveryHTML, () => {
        attachRecoveryEvents();
      });
    });
  }

  if (createBtn) {
    createBtn.addEventListener("click", (e) => {
      e.preventDefault();
      renderAuth(createHTML, () => {
        attachCreateEvents();
      });
    });
  }

  if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
      e.preventDefault();

      const username = document.getElementById('username').value;
      const password = document.getElementById('password').value;

      const captchaToken = (loginCaptchaWidgetId !== null)
        ? grecaptcha.getResponse(loginCaptchaWidgetId)
        : "";

      if (!captchaToken) {
        alert("Please verify the reCAPTCHA checkbox.");
        return;
      }

      fetch('login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}&g-recaptcha-response=${encodeURIComponent(captchaToken)}`
      })
      .then(res => res.text())
      .then(data => {
        const res = data.trim().toLowerCase();

        if (res === "captcha_required" || res === "captcha_failed") {
          alert("Captcha verification failed. Please try again.");
          if (loginCaptchaWidgetId !== null) grecaptcha.reset(loginCaptchaWidgetId);
          return;
        }

        if (res === 'admin') {
          window.location.href = "adminside2/index.php";
        } else if (res === 'success') {
          localStorage.setItem('isLoggedIn', 'true');

          resetInactivityTimer();
          updateHeaderUserInfo();
          updateHeaderProfileVisibility();
          updateNavFeatureIndicators();
          setActiveNav("profile-link");

          closeAuthModal();
          renderPage(myProfileHTML, "hide", () => {
            setTimeout(() => {
              loadProfile();
            }, 10);
          });
          showFooter();

          alert('Login successful!');
        } else if (data.includes('User not found')) {
          alert(data);
          renderAuth(createHTML, () => attachCreateEvents());
        } else {
          alert('Login failed! Username or Password is incorrect. ' + data.trim());
          if (loginCaptchaWidgetId !== null) grecaptcha.reset(loginCaptchaWidgetId);
        }
      })
      .catch(err => {
        alert('Login error: ' + err.message);
        if (loginCaptchaWidgetId !== null) grecaptcha.reset(loginCaptchaWidgetId);
      });
    });
  }
}

function attachRecoveryEvents() {
    const cancelBtn = document.getElementById("cancel-recovery");
    const form = document.getElementById("recovery-form");
    const sidForm = document.getElementById("studentid-form");
    
    forceUppercaseInput([
      "rec_student_id",
      "rec_lastname",
      "rec_firstname",
      "rec_mi",
      "rec_course",
      "rec_campus",
      "sid_lastname",
      "sid_firstname",
      "sid_mi",
      "sid_course",
      "sid_campus"
    ]);

    document.querySelectorAll(".tab").forEach(tab => {
        tab.addEventListener("click", () => {
            document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
            tab.classList.add("active");

            if (tab.dataset.tab === "account") {
                document.getElementById("recovery-form").style.display = "block";
                document.getElementById("studentid-form").style.display = "none";
            } else {
                document.getElementById("recovery-form").style.display = "none";
                document.getElementById("studentid-form").style.display = "block";
            }
        });
    });

    if (cancelBtn) {
      cancelBtn.addEventListener("click", () => {
        renderAuth(profileHTML, () => {
          attachProfileEvents();
          loginCaptchaWidgetId = null;
          setTimeout(renderLoginRecaptcha, 100);
        });
      });
    }

    if (form) {
        form.addEventListener("submit", e => {
            e.preventDefault();

            let fd = new FormData();
            fd.append("student_id", document.getElementById("rec_student_id").value.trim());
            fd.append("last_name", document.getElementById("rec_lastname").value.trim());
            fd.append("first_name", document.getElementById("rec_firstname").value.trim());
            fd.append("middle_initial", document.getElementById("rec_mi").value.trim());
            fd.append("course", document.getElementById("rec_course").value.trim());
            fd.append("campus", document.getElementById("rec_campus").value.trim());
            fd.append("grad_year", document.getElementById("rec_grad_year").value.trim());
            fd.append("email", document.getElementById("rec_email").value.trim());

            fetch("recovery_request.php", {
                method: "POST",
                body: fd
            })
            .then(r => r.text())
            .then(res => {
                const response = res.trim();

                if (response === "matched") {
                    alert("Your account username and password were sent to your email.");
                    renderAuth(profileHTML, () => {
                      attachProfileEvents();
                      loginCaptchaWidgetId = null;
                      setTimeout(renderLoginRecaptcha, 100);
                    });
                } 
                else if (response === "no_account") {
                    alert("Identity verified, but you don't have an account yet. Please register.");
                    renderAuth(createHTML, () => {
                      attachCreateEvents();
                    });
                }
                else if (response === "not_matched") {
                    alert("The information does not match our alumni records.");
                } 
                else {
                    alert("Server error: " + response);
                }
            })
            .catch(err => {
                alert("Network error: " + err);
                console.error(err);
            });
        });
    }

    if (sidForm) {
        sidForm.addEventListener("submit", e => {
            e.preventDefault();

            let fd = new FormData();
            fd.append("last_name", document.getElementById("sid_lastname").value.trim());
            fd.append("first_name", document.getElementById("sid_firstname").value.trim());
            fd.append("middle_initial", document.getElementById("sid_mi").value.trim());
            fd.append("course", document.getElementById("sid_course").value.trim());
            fd.append("campus", document.getElementById("sid_campus").value.trim());
            fd.append("grad_year", document.getElementById("sid_grad_year").value.trim());
            fd.append("email", document.getElementById("sid_email").value.trim());

            fetch("recover_student_id.php", {
                method: "POST",
                body: fd
            })
            .then(r => r.text())
            .then(res => {
                if (res.trim() === "matched") {
                    alert("Your Student ID was sent to your email.");

                    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
                    const accountTab = document.querySelector('.tab[data-tab="account"]');
                    if (accountTab) accountTab.classList.add("active");

                    const accountForm = document.getElementById("recovery-form");
                    const studentForm = document.getElementById("studentid-form");

                    if (accountForm) accountForm.style.display = "block";
                    if (studentForm) studentForm.style.display = "none";
                } else {
                    alert("The information does not match our alumni records.");
                }
            })
            .catch(err => {
                alert("Network error: " + err);
            });
        });
    }
}

function attachCreateEvents() {
    const cancelBtn = document.getElementById("cancel-create");
    const consentModal = document.getElementById("registerConsentModal");
    const consentCheck = document.getElementById("registerConsentCheck");
    const consentConfirm = document.getElementById("registerConsentConfirm");
    const consentCancel = document.getElementById("registerConsentCancel");
    
    forceUppercaseInput([
      "acc_id",
      "acc_lastname",
      "acc_firstname",
      "acc_mi",
      "acc_course",
      "acc_campus"
    ]);

    function hideRegisterConsentModal() {
        if (!consentModal) return;
        consentModal.classList.remove("show");
        consentModal.setAttribute("aria-hidden", "true");
        if (consentCheck) consentCheck.checked = false;
    }

    function showRegisterConsentModal() {
        if (!consentModal) return;
        consentModal.classList.add("show");
        consentModal.setAttribute("aria-hidden", "false");
    }

    function submitRegistrationAfterConsent() {
        if (!pendingRegisterFormData) return;

        fetch("createacc.php", {
            method: "POST",
            body: pendingRegisterFormData
        })
        .then(r => r.text())
        .then(res => {
            res = res.trim();

            if (res === "otp_sent") {
                hideRegisterConsentModal();
                pendingRegisterFormData = null;
                alert("✅ Verification code sent to your email.\nPlease enter the code to activate your account.");
                renderAuth(otpHTML, () => {
                  attachOtpEvents();
                });
            }
            else if (res === "created") {
                hideRegisterConsentModal();
                pendingRegisterFormData = null;
                alert("✅ Account created successfully!\n\nPlease check your email for your login details.");
                renderAuth(profileHTML, () => {
                  attachProfileEvents();
                  loginCaptchaWidgetId = null;
                  setTimeout(renderLoginRecaptcha, 100);
                });
            }
            else if (res === "exists") {
                hideRegisterConsentModal();
                pendingRegisterFormData = null;
                alert("An account already exists.\nWe will help you recover it.");

                const prefill = {
                  student_id: (document.getElementById("acc_id")?.value || "").trim(),
                  last_name: (document.getElementById("acc_lastname")?.value || "").trim(),
                  first_name: (document.getElementById("acc_firstname")?.value || "").trim(),
                  middle_initial: (document.getElementById("acc_mi")?.value || "").trim(),
                  course: (document.getElementById("acc_course")?.value || "").trim(),
                  campus: (document.getElementById("acc_campus")?.value || "").trim(),
                  grad_year: (document.getElementById("acc_grad_year")?.value || "").trim(),
                };

                goToRecoveryPrefilled(prefill);
            }
            else if (res === "not_found") {
                hideRegisterConsentModal();
                pendingRegisterFormData = null;
                alert("Your information does not match official alumni records.");
            }
            else {
                hideRegisterConsentModal();
                pendingRegisterFormData = null;
                alert("Server Error: " + res);
            }
        })
        .catch(err => {
            hideRegisterConsentModal();
            pendingRegisterFormData = null;
            alert("Network error: " + err);
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener("click", () => {
            pendingRegisterFormData = null;
            hideRegisterConsentModal();
            renderAuth(profileHTML, () => {
              attachProfileEvents();
              loginCaptchaWidgetId = null;
              setTimeout(renderLoginRecaptcha, 100);
            });
        });
    }

    if (consentCancel) {
        consentCancel.onclick = function () {
            pendingRegisterFormData = null;
            hideRegisterConsentModal();
        };
    }

    if (consentModal) {
        consentModal.onclick = function (e) {
            if (e.target === consentModal) {
                pendingRegisterFormData = null;
                hideRegisterConsentModal();
            }
        };
    }

    if (consentConfirm) {
        consentConfirm.onclick = function () {
            if (!consentCheck || !consentCheck.checked) {
                alert("You must agree to the Data Privacy and Research Consent before continuing.");
                return;
            }
            submitRegistrationAfterConsent();
        };
    }

    const form = document.getElementById("create-form");

    form.addEventListener("submit", function(e){
        e.preventDefault();

        let fd = new FormData();
        fd.append("student_id", acc_id.value.trim());
        fd.append("last_name", acc_lastname.value.trim());
        fd.append("first_name", acc_firstname.value.trim());
        fd.append("middle_initial", acc_mi.value.trim());
        fd.append("course", acc_course.value.trim());
        fd.append("campus", acc_campus.value.trim());
        fd.append("grad_year", acc_grad_year.value.trim());
        fd.append("email", acc_email.value.trim());

        pendingRegisterFormData = fd;
        showRegisterConsentModal();
    });
}

function goToRecoveryPrefilled(prefill) {
  renderAuth(recoveryHTML, () => {
    attachRecoveryEvents();
  });

  setTimeout(() => {
    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
    const accountTab = document.querySelector('.tab[data-tab="account"]');
    if (accountTab) accountTab.classList.add("active");

    const accountForm = document.getElementById("recovery-form");
    const studentForm = document.getElementById("studentid-form");
    if (accountForm) accountForm.style.display = "block";
    if (studentForm) studentForm.style.display = "none";

    const setVal = (id, val) => {
      const el = document.getElementById(id);
      if (!el) return;

      if (val != null && String(val).trim() !== "") {
        el.value = val;
        el.classList.add("autofilled");
      }
    };

    setVal("rec_student_id", prefill.student_id);
    setVal("rec_lastname", prefill.last_name);
    setVal("rec_firstname", prefill.first_name);
    setVal("rec_mi", prefill.middle_initial);
    setVal("rec_course", prefill.course);
    setVal("rec_campus", prefill.campus);
    setVal("rec_grad_year", prefill.grad_year);
  }, 50);
}

function attachOtpEvents(){
  const form = document.getElementById("otp-form");
  const cancelBtn = document.getElementById("cancel-otp");

  cancelBtn.addEventListener("click", () => {
    renderAuth(profileHTML, () => {
      attachProfileEvents();
      loginCaptchaWidgetId = null;
      setTimeout(renderLoginRecaptcha, 100);
    });
  });

  let isSubmitting = false; 

  form.addEventListener("submit", function(e){
    e.preventDefault();

    if (isSubmitting) return; 
    isSubmitting = true;

    const code = document.getElementById("otp_code").value.trim();

    let fd = new FormData();
    fd.append("otp", code);

    fetch("verify_otp.php", {
      method:"POST",
      body:fd
    })
    .then(r => r.text())
    .then(res => {
      isSubmitting = false; 
      res = res.trim();

      if (res === "created") {
        alert("✅ Your account has been verified!\nPlease check your email for your login credentials.");

        renderAuth(profileHTML, () => {
          attachProfileEvents();
          loginCaptchaWidgetId = null;
          setTimeout(renderLoginRecaptcha, 100);
        });

        loginCaptchaWidgetId = null;
        setTimeout(renderLoginRecaptcha, 100);
      }
      else if(res === "otp_invalid"){
        alert("Invalid verification code.");
      }
      else if(res === "otp_expired"){
        alert("Code expired. Please register again.");
      }
      else if(res === "no_pending"){
        alert("No pending registration found.");
      }
      else{
        alert("Server error: " + res);
      }
    })
    .catch(err => {
      isSubmitting = false; 
      alert("Network error: " + err);
    });
  });
}

homeLink.addEventListener('click', e => {
  e.preventDefault();
  setActiveNav("home-link");
  mainContent.innerHTML = homeHTML;
  renderPage(homeHTML, "show");
  showFooter();
});

profileLink.addEventListener('click', e => {
  e.preventDefault();
  setActiveNav("profile-link");

  if (isUserLoggedIn()) {
    renderPage(myProfileHTML, "hide", () => {
  setTimeout(() => {
  loadProfile();
  loadFeatureAccess();
  updateNavFeatureIndicators();
  attachSocialLinkEvents();
  attachProfileFeatureBoxEvents();
}, 10);
});
  } else {
    openAuthModal(profileHTML, () => {
      attachProfileEvents();
      loginCaptchaWidgetId = null;
      setTimeout(renderLoginRecaptcha, 100);
    });
  }
});

alumniLink.addEventListener('click', e => {
  e.preventDefault();
  setActiveNav("alumni-link");

  if (!isUserLoggedIn()) {
    renderPage(restrictedHTML, "hide", () => {
      attachRestrictedEvents();
    });
    return;
  }

  checkFeatureAndOpen('explore_alumni', () => {
    fetch('get_alumni.php')
      .then(res => res.json())
      .then(data => {
        const alumniData = Array.isArray(data) ? data : [];

        const uniquePrograms = [...new Set(
          alumniData
            .map(a => (a.program || '').trim())
            .filter(v => v !== '')
        )].sort();

        const uniqueYears = [...new Set(
          alumniData
            .map(a => String(a.year || '').trim())
            .filter(v => v !== '')
        )].sort((a, b) => Number(b) - Number(a));

        const uniqueCompanies = [...new Set(
          alumniData
            .map(a => (a.company || '').trim())
            .filter(v => v !== '')
        )];

        const featured = alumniData.slice(0, 3);

        const programOptions = uniquePrograms.map(program =>
          `<option value="${program}">${program}</option>`
        ).join('');

        const batchOptions = uniqueYears.map(year =>
          `<option value="${year}">Batch ${year}</option>`
        ).join('');

        const featuredHTML = featured.length > 0
          ? `
            <h3 class="alumni-featured-title">Featured Alumni</h3>
            <div class="alumni-featured-grid">
              ${featured.map(a => `
                <div class="featured-alumni-card">
                  <img src="${a.profile_pic && a.profile_pic !== '' ? a.profile_pic : 'images/default.png'}" alt="${a.name}">
                  <div class="featured-alumni-info">
                    <span class="tag">Career Spotlight</span>
                    <h3>${a.name || 'Alumni'}</h3>
                    <p>${a.program || '—'} ${a.year ? '• ' + a.year : ''}</p>
                    <p>${a.job === 'Others' && a.other_job_title ? a.other_job_title : (a.job || 'No job title yet')}</p>
                    <p>${a.company ? 'at ' + a.company : 'Company not provided'}</p>
                  </div>
                </div>
              `).join('')}
            </div>
          `
          : '';

        const cardsHTML = alumniData.length > 0
          ? alumniData.map((a, index) => `
            <div class="alumni-card"
                 data-index="${index}"
                 data-name="${(a.name || '').toLowerCase()}"
                 data-company="${(a.company || '').toLowerCase()}"
                 data-job="${(a.job || '').toLowerCase()}"
                 data-program="${a.program || ''}"
                 data-year="${a.year || ''}">
              <div class="alumni-avatar">
                <img src="${a.profile_pic && a.profile_pic !== '' ? a.profile_pic : 'images/default.png'}" alt="${a.name}">
              </div>

              <div class="alumni-info">
                <span class="alumni-badge">
                  <i class="fas fa-user-graduate"></i> ${a.program || 'Program'}${a.year ? ' • ' + a.year : ''}
                </span>

                <h3>${a.name || 'Unnamed Alumni'}</h3>

                <div class="alumni-meta">
                  <div><i class="fas fa-briefcase"></i> ${a.job || 'No job title yet'}</div>
                  <div><i class="fas fa-building"></i> ${a.company || 'No company provided'}</div>
                  <div><i class="fas fa-chart-line"></i> ${a.experience || 'Experience not specified'}</div>
                </div>

                <button class="view-profile-btn" data-index="${index}">View Details</button>
              </div>
            </div>
          `).join('')
          : `<div class="no-alumni">No alumni profiles found.</div>`;

        const alumniHTML = `
<section class="alumni-section">

  <div class="alumni-header">
    <div class="alumni-results" id="alumni-results-text">Showing ${alumniData.length} alumni</div>

    <div class="alumni-controls">
      <div class="search-box">
        <input type="text" id="alumni-search" placeholder="Search alumni by name, company, or job...">
        <button id="alumni-search-btn"><i class="fas fa-search"></i></button>
      </div>

      <select id="program-filter" class="program-filter">
        <option value="all">All Programs</option>
        ${programOptions}
      </select>

      <select id="batch-filter" class="batch-filter">
        <option value="all">All Batches</option>
        ${batchOptions}
      </select>

      <select id="sort-filter" class="sort-filter">
        <option value="latest">Latest Batch</option>
        <option value="oldest">Oldest Batch</option>
        <option value="name-asc">Name A-Z</option>
        <option value="name-desc">Name Z-A</option>
      </select>
    </div>
  </div>

  <div class="alumni-grid" id="alumni-grid">
    ${cardsHTML}
  </div>
</section>

<div class="alumni-modal" id="alumniModal">
  <div class="alumni-modal-box">
    <div class="alumni-modal-top">
      <div class="alumni-modal-image">
        <img id="modalAlumniImg" src="images/default.png" alt="Alumni">
      </div>

      <div class="alumni-modal-content">
        <button class="alumni-modal-close" id="closeAlumniModal">&times;</button>

        <span class="alumni-modal-tag" id="modalAlumniTag">Program</span>
        <h3 id="modalAlumniName">Alumni Name</h3>

        <div class="alumni-modal-details">
          <div class="alumni-modal-box-item">
            <span class="label">Program</span>
            <span class="value" id="modalProgram">—</span>
          </div>

          <div class="alumni-modal-box-item">
            <span class="label">Batch</span>
            <span class="value" id="modalYear">—</span>
          </div>

          <div class="alumni-modal-box-item">
            <span class="label">Job Title</span>
            <span class="value" id="modalJob">—</span>
          </div>

          <div class="alumni-modal-box-item">
            <span class="label">Company</span>
            <span class="value" id="modalCompany">—</span>
          </div>

          <div class="alumni-modal-box-item">
            <span class="label">Experience</span>
            <span class="value" id="modalExperience">—</span>
          </div>

          <div class="alumni-modal-box-item">
            <span class="label">Profile Status</span>
            <span class="value">Public Alumni Profile</span>
          </div>
        </div>

        <div class="alumni-modal-socials" id="alumniModalSocials"></div>
      </div>
    </div>
  </div>
</div>
`;

        renderPage(alumniHTML, "hide", () => {
          const searchInput = document.getElementById("alumni-search");
          const searchBtn = document.getElementById("alumni-search-btn");
          const batchFilter = document.getElementById("batch-filter");
          const programFilter = document.getElementById("program-filter");
          const sortFilter = document.getElementById("sort-filter");
          const grid = document.getElementById("alumni-grid");
          const resultText = document.getElementById("alumni-results-text");

          const modal = document.getElementById("alumniModal");
          const modalImg = document.getElementById("modalAlumniImg");
          const modalName = document.getElementById("modalAlumniName");
          const modalTag = document.getElementById("modalAlumniTag");
          const modalProgram = document.getElementById("modalProgram");
          const modalYear = document.getElementById("modalYear");
          const modalJob = document.getElementById("modalJob");
          const modalCompany = document.getElementById("modalCompany");
          const modalExperience = document.getElementById("modalExperience");
          const closeModalBtn = document.getElementById("closeAlumniModal");

          let filteredData = [...alumniData];

          function escapeHtml(text) {
            return String(text || '')
              .replace(/&/g, "&amp;")
              .replace(/</g, "&lt;")
              .replace(/>/g, "&gt;")
              .replace(/"/g, "&quot;")
              .replace(/'/g, "&#039;");
          }

          function openModal(item) {
            modalImg.src = item.profile_pic && item.profile_pic !== '' ? item.profile_pic : 'images/default.png';
            modalName.textContent = item.name || 'Unnamed Alumni';
            modalTag.textContent = `${item.program || 'Program'}${item.year ? ' • ' + item.year : ''}`;
            modalProgram.textContent = item.program || '—';
            modalYear.textContent = item.year || '—';
            modalJob.textContent = item.job || 'No job title yet';
            modalCompany.textContent = item.company || 'No company provided';
            modalExperience.textContent = item.experience || 'Experience not specified';

            const socialsBox = document.getElementById("alumniModalSocials");
            if (socialsBox) {
              let socialsHTML = "";

              if (item.facebook && item.facebook.trim() !== "") {
                socialsHTML += `
                  <a href="${item.facebook}" target="_blank" class="alumni-modal-social-link">
                    <i class="fab fa-facebook-f"></i> Facebook
                  </a>
                `;
              }

              if (item.linkedin && item.linkedin.trim() !== "") {
                socialsHTML += `
                  <a href="${item.linkedin}" target="_blank" class="alumni-modal-social-link">
                    <i class="fab fa-linkedin-in"></i> LinkedIn
                  </a>
                `;
              }

              socialsBox.innerHTML = socialsHTML;
            }

            modal.classList.add("show");
          }

          function renderCards(list) {
            if (!list || list.length === 0) {
              grid.innerHTML = `<div class="no-alumni">No alumni found. Try another search, batch, or program.</div>`;
              resultText.textContent = `Showing 0 alumni`;
              return;
            }

            grid.innerHTML = list.map((a, index) => `
              <div class="alumni-card">
                <div class="alumni-avatar">
                  <img src="${a.profile_pic && a.profile_pic !== '' ? a.profile_pic : 'images/default.png'}" alt="${escapeHtml(a.name || 'Alumni')}">
                </div>

                <div class="alumni-info">
                  <span class="alumni-badge">
                    <i class="fas fa-user-graduate"></i> ${escapeHtml(a.program || 'Program')}${a.year ? ' • ' + escapeHtml(a.year) : ''}
                  </span>

                  <h3>${escapeHtml(a.name || 'Unnamed Alumni')}</h3>

                  <div class="alumni-meta">
                    <div><i class="fas fa-briefcase"></i> ${escapeHtml(a.job || 'No job title yet')}</div>
                    <div><i class="fas fa-building"></i> ${escapeHtml(a.company || 'No company provided')}</div>
                    <div><i class="fas fa-chart-line"></i> ${escapeHtml(a.experience || 'Experience not specified')}</div>
                  </div>

                  <button class="view-profile-btn" data-real-index="${alumniData.indexOf(a)}">View Details</button>
                </div>
              </div>
            `).join('');

            resultText.textContent = `Showing ${list.length} alumni`;

            document.querySelectorAll(".view-profile-btn").forEach(btn => {
              btn.addEventListener("click", function() {
                const realIndex = parseInt(this.getAttribute("data-real-index"), 10);
                if (!isNaN(realIndex) && alumniData[realIndex]) {
                  openModal(alumniData[realIndex]);
                }
              });
            });
          }

          function applyFilters() {
            const term = (searchInput.value || '').toLowerCase().trim();
            const selectedYear = batchFilter.value;
            const selectedProgram = programFilter.value;
            const sortValue = sortFilter.value;

            filteredData = alumniData.filter(a => {
              const name = (a.name || '').toLowerCase();
              const company = (a.company || '').toLowerCase();
              const job = (a.job || '').toLowerCase();
              const year = String(a.year || '');
              const program = a.program || '';

              const matchSearch =
                name.includes(term) ||
                company.includes(term) ||
                job.includes(term);

              const matchYear = selectedYear === 'all' || year === selectedYear;
              const matchProgram = selectedProgram === 'all' || program === selectedProgram;

              return matchSearch && matchYear && matchProgram;
            });

            filteredData.sort((a, b) => {
              if (sortValue === 'latest') return Number(b.year || 0) - Number(a.year || 0);
              if (sortValue === 'oldest') return Number(a.year || 0) - Number(b.year || 0);
              if (sortValue === 'name-asc') return String(a.name || '').localeCompare(String(b.name || ''));
              if (sortValue === 'name-desc') return String(b.name || '').localeCompare(String(a.name || ''));
              return 0;
            });

            renderCards(filteredData);
          }

          if (searchBtn) searchBtn.addEventListener("click", applyFilters);
          if (searchInput) searchInput.addEventListener("keyup", applyFilters);
          if (batchFilter) batchFilter.addEventListener("change", applyFilters);
          if (programFilter) programFilter.addEventListener("change", applyFilters);
          if (sortFilter) sortFilter.addEventListener("change", applyFilters);

          if (closeModalBtn) {
            closeModalBtn.addEventListener("click", () => {
              modal.classList.remove("show");
            });
          }

          if (modal) {
            modal.addEventListener("click", function(ev) {
              if (ev.target === modal) {
                modal.classList.remove("show");
              }
            });
          }

          renderCards(alumniData);
        });

      })
      .catch(err => {
        console.error('Error fetching alumni:', err);
        renderPage(`<p style="padding:20px;">Error loading alumni profiles.</p>`, "hide");
      });
  });
});

function attachProfileFeatureBoxEvents() {
  const exploreBox = document.getElementById("feature-box-explore");
  const careerBox = document.getElementById("feature-box-career");
  const groupsBox = document.getElementById("feature-box-groups");

  if (exploreBox && !exploreBox.dataset.bound) {
    exploreBox.dataset.bound = "1";
    exploreBox.addEventListener("click", function() {
      alumniLink.click();
    });
  }

  if (careerBox && !careerBox.dataset.bound) {
    careerBox.dataset.bound = "1";
    careerBox.addEventListener("click", function() {
      newsLink.click();
    });
  }

  if (groupsBox && !groupsBox.dataset.bound) {
    groupsBox.dataset.bound = "1";
    groupsBox.addEventListener("click", function() {
      comgroupsLink.click();
    });
  }
}

function loadFeatureAccess() {
  fetch('get_feature_access.php')
    .then(res => res.json())
    .then(data => {
      if (!data || !data.success) return;

      const progress = data.progress || {};
      const features = data.features || {};
      const account = data.account || {};

      const percentEl = document.getElementById('profile-progress-percent');
      const summaryEl = document.getElementById('profile-progress-summary');
      const fillEl = document.getElementById('profile-progress-fill');
      const missingEl = document.getElementById('profile-missing-fields');

      if (percentEl) {
        percentEl.textContent = (progress.percent || 0) + '%';
      }

      if (summaryEl) {
        summaryEl.textContent = `${progress.filled_count || 0} of ${progress.total_required || 0} required fields completed`;
      }

      if (fillEl) {
        fillEl.style.width = (progress.percent || 0) + '%';
      }

      if (missingEl) {
        const missingFields = Array.isArray(progress.missing_fields) ? progress.missing_fields : [];

        if (missingFields.length === 0) {
          missingEl.innerHTML = `<span class="profile-empty-note">All required fields are completed.</span>`;
        } else {
          missingEl.innerHTML = missingFields.map(field =>
            `<span class="missing-chip">${field}</span>`
          ).join('');
        }
      }

      const setFeatureState = (badgeId, textId, unlocked, lockedText, unlockedText) => {
        const badge = document.getElementById(badgeId);
        const text = document.getElementById(textId);

        if (badge) {
          badge.textContent = unlocked ? 'Unlocked' : 'Locked';
          badge.classList.remove('unlocked', 'locked');
          badge.classList.add(unlocked ? 'unlocked' : 'locked');
        }

        if (text) {
          text.textContent = unlocked ? unlockedText : lockedText;
        }
      };

      setFeatureState(
        'unlock-explore-badge',
        'unlock-explore-text',
        !!(features.explore_alumni && features.explore_alumni.unlocked),
        `Complete your profile to at least 80% to unlock Explore Alumni. Current progress: ${features.explore_alumni?.current_percent || 0}%.`,
        'Explore Alumni is now available to your account.'
      );

      const careerDaysLeft = features.career_opportunities?.days_left || 0;
      setFeatureState(
        'unlock-career-badge',
        'unlock-career-text',
        !!(features.career_opportunities && features.career_opportunities.unlocked),
        `Complete your profile to 100% and wait until your account is 3 days old. Current account age: ${account.age_days || 0} day(s). ${careerDaysLeft > 0 ? 'Remaining: ' + careerDaysLeft + ' day(s).' : ''}`,
        'Career Opportunities is now available to your account.'
      );

      const groupsDaysLeft = features.community_groups?.days_left || 0;
      setFeatureState(
        'unlock-groups-badge',
        'unlock-groups-text',
        !!(features.community_groups && features.community_groups.unlocked),
        `Complete your profile to 100% and wait until your account is 5 days old. Current account age: ${account.age_days || 0} day(s). ${groupsDaysLeft > 0 ? 'Remaining: ' + groupsDaysLeft + ' day(s).' : ''}`,
        'Community Groups is now available to your account.'
      );
    })
    .catch(err => {
      console.warn('Could not load feature access:', err);
    });
}

function getFeatureAccessData() {
  return fetch('get_feature_access.php')
    .then(res => res.json())
    .catch(() => ({ success: false }));
}

function renderLockedFeaturePage(title, message, details = []) {
  const detailsHTML = details.length > 0
    ? `<ul style="margin:10px 0 0 18px; padding:0; color:#5f6c5f; line-height:1.7;">
         ${details.map(item => `<li>${item}</li>`).join('')}
       </ul>`
    : '';

  const lockedHTML = `
    <div class="restricted-container">
      <div class="restricted-box" style="max-width:720px; text-align:left;">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
          <i class="fas fa-lock fa-2x" style="color:#175515;"></i>
          <div>
            <h3 style="margin:0; color:#175515;">${title}</h3>
            <p style="margin:4px 0 0 0; color:#6a766a;">This feature is not available yet for your account.</p>
          </div>
        </div>

        <div style="background:#f8fbf8; border:1px solid #e2ebe2; border-radius:14px; padding:14px 16px;">
          <p style="margin:0; color:#2f3b2f; line-height:1.7;">${message}</p>
          ${detailsHTML}
        </div>

        <div class="locked-action-buttons">
  <button type="button" id="goToMyProfileLockedBtn" class="locked-action-btn locked-action-primary">
    Go to My Profile
  </button>
  <button type="button" id="goToHomeLockedBtn" class="locked-action-btn locked-action-secondary">
    Back to Home
  </button>
</div>
      </div>
    </div>
  `;

  renderPage(lockedHTML, "hide", () => {
    const profileBtn = document.getElementById("goToMyProfileLockedBtn");
    const homeBtn = document.getElementById("goToHomeLockedBtn");

    if (profileBtn) {
      profileBtn.addEventListener("click", function() {
        setActiveNav("profile-link");
        renderPage(myProfileHTML, "hide", () => {
          setTimeout(() => {
            loadProfile();
            loadFeatureAccess();
            attachSocialLinkEvents();
          }, 10);
        });
      });
    }

    if (homeBtn) {
      homeBtn.addEventListener("click", function() {
        setActiveNav("home-link");
        renderPage(homeHTML, "show");
        showFooter();
      });
    }
  });
}

function checkFeatureAndOpen(featureKey, onUnlocked) {
  getFeatureAccessData().then(data => {
    if (!data || !data.success) {
      alert("Unable to check feature access right now.");
      return;
    }

    const progress = data.progress || {};
    const features = data.features || {};
    const account = data.account || {};
    const missingFields = Array.isArray(progress.missing_fields) ? progress.missing_fields : [];

    if (featureKey === 'explore_alumni') {
      if (features.explore_alumni && features.explore_alumni.unlocked) {
        onUnlocked();
        return;
      }

      renderLockedFeaturePage(
        'Explore Alumni is Locked',
        `Complete your profile to at least 80% to unlock Explore Alumni. Your current completion is ${features.explore_alumni?.current_percent || 0}%.`,
        missingFields.length ? [`Missing fields: ${missingFields.join(', ')}`] : []
      );
      return;
    }

    if (featureKey === 'career_opportunities') {
      if (features.career_opportunities && features.career_opportunities.unlocked) {
        onUnlocked();
        return;
      }

      const details = [];
      details.push(`Current profile completion: ${features.career_opportunities?.current_percent || 0}%`);
      details.push(`Current account age: ${account.age_days || 0} day(s)`);
      if ((features.career_opportunities?.days_left || 0) > 0) {
        details.push(`Remaining wait time: ${features.career_opportunities.days_left} day(s)`);
      }
      if (missingFields.length) {
        details.push(`Missing fields: ${missingFields.join(', ')}`);
      }

      renderLockedFeaturePage(
        'Career Opportunities is Locked',
        'To unlock Career Opportunities, your profile must be 100% complete and your account must be at least 3 days old.',
        details
      );
      return;
    }

    if (featureKey === 'community_groups') {
      if (features.community_groups && features.community_groups.unlocked) {
        onUnlocked();
        return;
      }

      const details = [];
      details.push(`Current profile completion: ${features.community_groups?.current_percent || 0}%`);
      details.push(`Current account age: ${account.age_days || 0} day(s)`);
      if ((features.community_groups?.days_left || 0) > 0) {
        details.push(`Remaining wait time: ${features.community_groups.days_left} day(s)`);
      }
      if (missingFields.length) {
        details.push(`Missing fields: ${missingFields.join(', ')}`);
      }

      renderLockedFeaturePage(
        'Community Groups is Locked',
        'To unlock Community Groups, your profile must be 100% complete and your account must be at least 5 days old.',
        details
      );
    }
  });
}

function updateNavFeatureIndicators() {
  const alumniNav = document.getElementById("alumni-link");
  const newsNav = document.getElementById("news-link");
  const groupsNav = document.getElementById("comgroups-link");

  if (!alumniNav || !newsNav || !groupsNav) return;

  const setIndicator = (el, unlocked) => {
    const label = el.getAttribute("data-base-label") || el.textContent.replace(/\s*[🔒✅]$/, '').trim();
    el.setAttribute("data-base-label", label);

    if (unlocked) {
      el.innerHTML = `${label} <span class="nav-lock-mark unlocked" title="Unlocked"><i class="fas fa-circle-check"></i></span>`;
      el.classList.remove("locked-link");
    } else {
      el.innerHTML = `${label} <span class="nav-lock-mark locked" title="Locked"><i class="fas fa-lock"></i></span>`;
      el.classList.add("locked-link");
    }
  };

  if (!isUserLoggedIn()) {
    setIndicator(alumniNav, false);
    setIndicator(newsNav, false);
    setIndicator(groupsNav, false);
    return;
  }

  fetch('get_feature_access.php')
    .then(res => res.json())
    .then(data => {
      if (!data || !data.success) {
        setIndicator(alumniNav, false);
        setIndicator(newsNav, false);
        setIndicator(groupsNav, false);
        return;
      }

      const features = data.features || {};

      setIndicator(alumniNav, !!(features.explore_alumni && features.explore_alumni.unlocked));
      setIndicator(newsNav, !!(features.career_opportunities && features.career_opportunities.unlocked));
      setIndicator(groupsNav, !!(features.community_groups && features.community_groups.unlocked));
    })
    .catch(() => {
      setIndicator(alumniNav, false);
      setIndicator(newsNav, false);
      setIndicator(groupsNav, false);
    });
}

function attachCommunityScripts() {
    let messagePolling = null;
    let currentGroupId = null;
    let activeGroupId = null;

    const container = document.getElementById("groupsContainer");
    container.innerHTML = "Loading groups...";

    fetch("get_groups.php")
        .then(res => res.json())
        .then(groups => {
            container.innerHTML = groups.map(g => `
                <div class="group-item"
                    data-id="${g.id}"
                    data-name="${g.group_name}"
                    data-desc="${g.group_description}">
                    <h4>${g.group_name}</h4>
                    <p>${g.group_description}</p>
                </div>
            `).join("");

            document.querySelectorAll(".group-item").forEach(item => {
                item.addEventListener("click", () => {
                    const groupId = item.dataset.id;
                    if (currentGroupId === groupId) return;

                    currentGroupId = groupId;
                    activeGroupId = groupId;
                    loadSelectedGroup(item);
                });
            });
        });

    function loadSelectedGroup(item) {
        const groupId = item.dataset.id;

        document.getElementById("chatHeader").style.display = "flex";
        document.getElementById("composerWrap").style.display = "block";

        document.getElementById("chatGroupName").textContent = item.dataset.name;
        document.getElementById("chatGroupDesc").textContent = item.dataset.desc;

        loadGroupMessages(groupId);

        if (messagePolling) clearInterval(messagePolling);

        messagePolling = setInterval(() => {
            loadGroupMessages(groupId, true);
        }, 1500);
    }

    function loadGroupMessages(groupId, skipScroll = false) {
        fetch("get_group_messages.php?id=" + groupId)
            .then(res => res.json())
            .then(messages => {
                const msgBox = document.getElementById("chatMessages");

                msgBox.innerHTML = messages.map(m => {
                    if (m.is_me) {
                        return `
                            <div class="msg me">
                                <div class="bubble">
                                    <div class="text">${m.message}</div>
                                    ${m.image ? `<img class="msg-img" src="${m.image}">` : ""}
                                    <div class="time">${m.time}</div>
                                </div>
                            </div>
                        `;
                    }

                    return `
                        <div class="msg other">
                            <img class="chat-avatar" src="${m.profile_pic}">
                            <div class="bubble">
                                <div class="meta">
                                    <span class="name">${m.username}</span>
                                    <span class="time">${m.time}</span>
                                </div>
                                <div class="text">${m.message}</div>
                                ${m.image ? `<img class="msg-img" src="${m.image}">` : ""}
                            </div>
                        </div>
                    `;
                }).join("");

                if (!skipScroll) {
                    msgBox.scrollTop = msgBox.scrollHeight;
                }
            });
    }

    const composerForm = document.getElementById("composerForm");
    const messageInput = document.getElementById("messageInput");

    composerForm.addEventListener("submit", e => {
        e.preventDefault();

        if (!activeGroupId) {
            alert("Please select a group first.");
            return;
        }

        let fd = new FormData();
        fd.append("group_id", activeGroupId);
        fd.append("message", messageInput.value);

        fetch("send_message.php", {
            method: "POST",
            body: fd
        })
        .then(r => r.text())
        .then(res => {
            res = res.trim();

            if (res === "success") {
                messageInput.value = "";
                loadGroupMessages(activeGroupId);
            }
            else if (res.startsWith("slowmode_")) {
                const secondsLeft = res.replace("slowmode_", "");
                alert("Slow mode is enabled. Please wait " + secondsLeft + " second(s) before sending another message.");
            }
            else if (res === "inappropriate") {
                alert("Your message contains inappropriate content and was not sent.");
            }
            else if (res === "moderation_error") {
                alert("Message screening is currently unavailable. Please try again.");
            }
            else if (res === "empty") {
                alert("Please enter a message first.");
            }
            else if (res === "not_logged_in") {
                alert("You must be logged in.");
            }
            else {
                alert("Error: " + res);
            }
        })
        .catch(err => {
            alert("Network Error: " + err);
        });
    });
}

function formatNotifTime(dateString) {
  if (!dateString) return "";

  const parts = String(dateString).trim().split(/[- :]/);
  if (parts.length < 6) return dateString;

  const year = parseInt(parts[0], 10);
  const month = parseInt(parts[1], 10) - 1;
  const day = parseInt(parts[2], 10);
  const hour = parseInt(parts[3], 10);
  const minute = parseInt(parts[4], 10);
  const second = parseInt(parts[5], 10);

  const d = new Date(year, month, day, hour, minute, second);

  return d.toLocaleString("en-PH", {
    timeZone: "Asia/Manila",
    year: "numeric",
    month: "numeric",
    day: "numeric",
    hour: "numeric",
    minute: "2-digit",
    second: "2-digit",
    hour12: true
  });
}

function renderHeaderNotifications() {
  const wrap = document.getElementById("headerNotification");
  const badge = document.getElementById("notifBadge");
  const list = document.getElementById("notifList");
  const hint = document.getElementById("notifHint");

  if (!wrap || !badge || !list) return;

  const isLoggedIn = localStorage.getItem("isLoggedIn") === "true";
  wrap.style.display = isLoggedIn ? "flex" : "none";

  if (!isLoggedIn) {
    badge.style.display = "none";
    if (hint) hint.style.display = "none";
    list.innerHTML = `<div class="notif-empty">No notifications yet.</div>`;
    return;
  }

  fetch("get_notifications.php")
    .then(res => res.json())
    .then(notifications => {
      if (!notifications || notifications.length === 0) {
        badge.style.display = "none";
        if (hint) hint.style.display = "none";
        list.innerHTML = `<div class="notif-empty">No unread notifications.</div>`;
        return;
      }

      badge.style.display = "flex";
      badge.textContent = notifications.length > 99 ? "99+" : notifications.length;
      if (hint) hint.style.display = "block";

      list.innerHTML = notifications.map(item => `
        <div class="notif-item">
          <div class="notif-icon">
            <i class="fas fa-envelope"></i>
          </div>
          <div class="notif-content">
            <div class="notif-title">${item.message}</div>
            <div class="notif-time">${formatNotifTime(item.created_at)}</div>
            <div style="margin-top:8px;">
              <button type="button"
                      class="mark-read-btn"
                      data-id="${item.id}"
                      style="border:none;background:#175515;color:#fff;padding:6px 10px;border-radius:6px;cursor:pointer;font-size:12px;">
                Mark as Read
              </button>
            </div>
          </div>
        </div>
      `).join("");

      document.querySelectorAll(".mark-read-btn").forEach(btn => {
        btn.addEventListener("click", function() {
          const id = this.getAttribute("data-id");

          fetch("mark_notification_read.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + encodeURIComponent(id)
          })
          .then(res => res.text())
          .then(resp => {
            if (resp.trim() === "success") {
              renderHeaderNotifications();
              renderNotificationInbox();
            } else {
              alert("Failed to mark notification as read.");
            }
          })
          .catch(err => {
            alert("Network error: " + err);
          });
        });
      });
    })
    .catch(err => {
      console.error("Notification load error:", err);
      badge.style.display = "none";
      if (hint) hint.style.display = "none";
      list.innerHTML = `<div class="notif-empty">No notifications yet.</div>`;
    });
}

let notificationPolling = null;

function startNotificationPolling() {
  if (notificationPolling) {
    clearInterval(notificationPolling);
  }

  if (!isUserLoggedIn()) return;

  notificationPolling = setInterval(() => {
    renderHeaderNotifications();

    const inboxModal = document.getElementById("notifInboxModal");
    if (inboxModal && inboxModal.classList.contains("show")) {
      renderNotificationInbox();
    }
  }, 5000);
}

function stopNotificationPolling() {
  if (notificationPolling) {
    clearInterval(notificationPolling);
    notificationPolling = null;
  }
}

function attachHeaderNotificationEvents() {
  const bellBtn = document.getElementById("notifBellBtn");
const dropdown = document.getElementById("notifDropdown");
const clearBtn = document.getElementById("clearNotifBtn");
const inboxBtn = document.getElementById("openNotifInboxBtn");
const hint = document.getElementById("notifHint");

  if (bellBtn && !bellBtn.dataset.bound) {
    bellBtn.dataset.bound = "1";
    bellBtn.addEventListener("click", function(e) {
      e.stopPropagation();

      const isOpening = dropdown.style.display !== "block";
      dropdown.style.display = isOpening ? "block" : "none";

      if (isOpening) {
  renderHeaderNotifications();
  if (hint) hint.style.display = "none";
}
    });
  }

  if (clearBtn && !clearBtn.dataset.bound) {
    clearBtn.dataset.bound = "1";
    clearBtn.addEventListener("click", function() {
      fetch("mark_all_notifications_read.php", { method: "POST" })
        .then(res => res.text())
        .then(resp => {
          if (resp.trim() === "success") {
            renderHeaderNotifications();
            if (typeof renderNotificationInbox === "function") {
              renderNotificationInbox();
            }
          } else {
            alert("Failed to mark notifications as read.");
          }
        })
        .catch(err => {
          alert("Network error: " + err);
        });
    });
  }

  if (inboxBtn && !inboxBtn.dataset.bound) {
    inboxBtn.dataset.bound = "1";
    inboxBtn.addEventListener("click", function(e) {
      e.stopPropagation();

      const modal = document.getElementById("notifInboxModal");
      if (!modal) return;

      modal.classList.add("show");
      modal.setAttribute("aria-hidden", "false");

      if (typeof renderNotificationInbox === "function") {
        renderNotificationInbox();
      }
    });
  }

  document.addEventListener("click", function(e) {
    if (!dropdown || !bellBtn) return;
    if (!dropdown.contains(e.target) && !bellBtn.contains(e.target)) {
      dropdown.style.display = "none";
    }
  });
}

function forceUppercaseInput(idList) {
  idList.forEach(id => {
    const el = document.getElementById(id);
    if (!el || el.dataset.uppercaseBound === "1") return;

    el.dataset.uppercaseBound = "1";

    el.addEventListener("input", function () {
      const currentValue = this.value;
      const upperValue = currentValue.toUpperCase();

      if (currentValue !== upperValue) {
        this.value = upperValue;
      }
    });

    el.addEventListener("blur", function () {
      this.value = this.value.toUpperCase();
    });
  });
}

function attachRestrictedEvents() {}

document.addEventListener('DOMContentLoaded', () => {
  updateHeaderUserInfo();
  updateHeaderProfileVisibility();
  attachHeaderNotificationEvents();
  renderHeaderNotifications();
  attachNotificationInboxEvents();
  startNotificationPolling();
  updateNavFeatureIndicators();

  if (isUserLoggedIn() && localStorage.getItem("afterRefreshGoProfile") === "1") {
  localStorage.removeItem("afterRefreshGoProfile");
  setActiveNav("profile-link");
  mainContent.innerHTML = myProfileHTML;
  hideFooter();
  setTimeout(() => {
  loadProfile();
  loadFeatureAccess();
  updateNavFeatureIndicators();
  attachSocialLinkEvents();
  attachProfileFeatureBoxEvents();
}, 10);
  return;
}

  if (isUserLoggedIn()) {
    const lastNav = localStorage.getItem("activeNav") || "home-link";
    setActiveNav(lastNav);

    if (lastNav === "profile-link") {
  mainContent.innerHTML = myProfileHTML;
  hideFooter();
  setTimeout(() => {
  loadProfile();
  loadFeatureAccess();
  updateNavFeatureIndicators();
  attachSocialLinkEvents();
  attachProfileFeatureBoxEvents();
}, 10);
  return;
}
  }

  setActiveNav("home-link");
  mainContent.innerHTML = homeHTML;
});

function attachInsightsScripts() {
  const toggleBtn = document.getElementById("createToggleBtn");
  const form = document.getElementById("formContainer");
  const modal = document.getElementById("insightModal");
  const closeModalBtn = document.getElementById("closeInsightModal");
  const closeModalBtnBottom = document.getElementById("closeInsightModalBottom");

  if (toggleBtn && form) {
    toggleBtn.addEventListener("click", () => {
      if (form.style.display === "none") {
        form.style.display = "block";
        toggleBtn.innerHTML = `<i class="fas fa-minus"></i> Hide Composer`;
      } else {
        form.style.display = "none";
        toggleBtn.innerHTML = `<i class="fas fa-plus"></i> Share Insight`;
      }
    });
  }

  const postForm = document.getElementById("postForm");

  if (postForm) {
    postForm.addEventListener("submit", e => {
      e.preventDefault();

      let formData = new FormData(postForm);

      fetch("post_insight.php", {
        method: "POST",
        body: formData
      })
      .then(r => r.text())
      .then(res => {
        if (res.trim() === "success") {
          alert("Insight posted successfully!");
          newsLink.click();
        }
        else if (res === "not_logged_in") {
          alert("You must be logged in to post insights.");
        }
        else if (res === "missing_fields") {
          alert("Please complete all fields before posting.");
        }
        else if (res === "image_error") {
          alert("There was a problem uploading your image.");
        }
        else {
          alert("Database Error: " + res);
        }
      })
      .catch(err => {
        alert("Network Error: " + err);
      });
    });
  }

  function getBadgeClass(type) {
    if (type === "success") return "success";
    if (type === "achievement") return "achievement";
    if (type === "job") return "job";
    return "success";
  }

  function getBadgeLabel(type) {
    if (type === "success") return `<i class="fas fa-star"></i> SUCCESS STORY`;
    if (type === "achievement") return `<i class="fas fa-trophy"></i> ACHIEVEMENT`;
    if (type === "job") return `<i class="fas fa-briefcase"></i> JOB POSTING`;
    return `<i class="fas fa-newspaper"></i> INSIGHT`;
  }

  function escapeHtml(text) {
    return String(text || '')
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

 function openInsightModal(item) {
  const modalImage = document.getElementById("modalInsightImage");
  const modalBadge = document.getElementById("modalInsightBadge");
  const modalTitle = document.getElementById("modalInsightTitle");
  const modalAvatar = document.getElementById("modalInsightAvatar");
  const modalUser = document.getElementById("modalInsightUser");
  const modalDate = document.getElementById("modalInsightDate");
  const modalCompany = document.getElementById("modalInsightCompany");
  const modalDesc = document.getElementById("modalInsightDescription");
  const modalBox = document.querySelector(".insight-modal-box");

  if (!modal) return;

  modalImage.src = item.image || "images/default.png";
  modalTitle.textContent = item.title || "Untitled Insight";
  modalAvatar.src = item.profile_pic || "images/default.png";
  modalUser.textContent = item.user || "User";
  modalDate.textContent = item.posted || "";
  modalDesc.textContent = item.description || "";

  modalBadge.className = `insight-type-badge ${getBadgeClass(item.type)}`;
  modalBadge.innerHTML = getBadgeLabel(item.type);

  if (modalBox) {
    modalBox.classList.remove("success-theme", "achievement-theme", "job-theme");

    if (item.type === "success") {
      modalBox.classList.add("success-theme");
    } else if (item.type === "achievement") {
      modalBox.classList.add("achievement-theme");
    } else if (item.type === "job") {
      modalBox.classList.add("job-theme");
    }
  }

  if (item.company && item.company.trim() !== "") {
    modalCompany.style.display = "inline-flex";
    modalCompany.textContent = item.company;
  } else {
    modalCompany.style.display = "none";
    modalCompany.textContent = "";
  }

  modal.style.display = "flex";
}

  fetch("alumni_insights.php?mode=json")
    .then(r => r.json())
    .then(data => {
      const emptyBox = document.getElementById("emptyBox");
      const grid = document.getElementById("insights-grid");
      const featuredWrap = document.getElementById("featuredInsightWrap");

      if (!data || data.length === 0) {
        emptyBox.style.display = "block";
        if (grid) grid.style.display = "none";
        if (featuredWrap) featuredWrap.innerHTML = "";
        return;
      }

      const posts = Array.isArray(data) ? data : [];
      const featured = posts[0];
      const rest = posts.slice(1);

      if (featuredWrap && featured) {
        featuredWrap.innerHTML = `
          <div class="featured-insight-card" data-type="${featured.type}">
            <div class="featured-insight-image">
              <img src="${featured.image || 'images/default.png'}" alt="${escapeHtml(featured.title || 'Insight')}">
            </div>

            <div class="featured-insight-content">
              <div class="featured-label">
                <i class="fas fa-fire"></i> Featured Insight
              </div>

              <h3 class="featured-insight-title">${escapeHtml(featured.title || 'Untitled Insight')}</h3>

              <p class="featured-insight-text">${escapeHtml(featured.description || '')}</p>

              <div class="featured-insight-meta">
                <div class="featured-author">
                  <img src="${featured.profile_pic || 'images/default.png'}" alt="${escapeHtml(featured.user || 'User')}">
                  <div>
                    <div class="featured-author-name">${escapeHtml(featured.user || 'User')}</div>
                    <div class="featured-author-date">${escapeHtml(featured.posted || '')}</div>
                  </div>
                </div>

                <button class="read-featured-btn" data-featured="1">Read More</button>
              </div>
            </div>
          </div>
        `;
      }

      if (grid) {
        grid.style.display = "grid";
        grid.innerHTML = rest.map((item, index) => `
          <div class="insight-feed-card" data-type="${item.type}" data-index="${index}">
            <div class="insight-feed-image">
              <img src="${item.image || 'images/default.png'}" alt="${escapeHtml(item.title || 'Insight')}">
            </div>

            <div class="insight-feed-body">
              <div class="insight-type-badge ${getBadgeClass(item.type)}">
                ${getBadgeLabel(item.type)}
              </div>

              <h3 class="insight-feed-title">${escapeHtml(item.title || 'Untitled Insight')}</h3>

              ${item.company ? `<div class="insight-feed-company">${escapeHtml(item.company)}</div>` : ""}

              <p class="insight-feed-desc">${escapeHtml(item.description || '')}</p>

              <div class="insight-feed-footer">
                <div class="insight-feed-author">
                  <img src="${item.profile_pic || 'images/default.png'}" alt="${escapeHtml(item.user || 'User')}">
                  <div>
                    <div class="insight-feed-author-name">${escapeHtml(item.user || 'User')}</div>
                    <div class="insight-feed-author-date">${escapeHtml(item.posted || '')}</div>
                  </div>
                </div>

                <button class="read-insight-btn" data-open-index="${index}">Read More</button>
              </div>
            </div>
          </div>
        `).join("");
      }

      if (emptyBox) emptyBox.style.display = "none";

      const featuredBtn = document.querySelector(".read-featured-btn");
      if (featuredBtn && featured) {
        featuredBtn.addEventListener("click", () => openInsightModal(featured));
      }

      document.querySelectorAll(".read-insight-btn").forEach(btn => {
        btn.addEventListener("click", function() {
          const idx = parseInt(this.getAttribute("data-open-index"), 10);
          if (!isNaN(idx) && rest[idx]) {
            openInsightModal(rest[idx]);
          }
        });
      });

      activateFilters();
      activateSearch();
    });

  fetch("alumni_insights.php?mode=my_posts")
    .then(r => r.json())
    .then(data => {
      const myPostsList = document.getElementById("my-posts-list");

      if (!data || data.length === 0) {
        myPostsList.innerHTML = `
          <p style="font-size:13px; color:#888; margin:0;">You have not posted anything yet.</p>
        `;
        return;
      }

      myPostsList.innerHTML = data.map(item => `
        <div class="my-post-item" data-id="${item.id}" style="border:1px solid #e5e5e5; border-radius:12px; padding:12px; margin-bottom:10px; background:#fafafa;">
          <div style="font-weight:700; color:#175515; margin-bottom:6px;">
            ${item.title}
          </div>

          <div style="font-size:12px; color:#666; margin-bottom:4px;">
            ${item.type.toUpperCase()}
          </div>

          <div style="font-size:12px; color:#888; margin-bottom:10px;">
            ${item.posted}
          </div>

          <button class="delete-my-post-btn" data-id="${item.id}" style="background:#c62828; color:#fff; border:none; padding:7px 12px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600;">
            Delete
          </button>
        </div>
      `).join("");

      document.querySelectorAll(".delete-my-post-btn").forEach(btn => {
        btn.addEventListener("click", function() {
          const insightId = this.dataset.id;

          if (!confirm("Are you sure you want to delete this post?")) {
            return;
          }

          let formData = new FormData();
          formData.append("id", insightId);

          fetch("delete_insight.php", {
            method: "POST",
            body: formData
          })
          .then(r => r.text())
          .then(res => {
            if (res.trim() === "success") {
              alert("Post deleted successfully!");
              newsLink.click();
            }
            else if (res.trim() === "not_logged_in") {
              alert("You must be logged in.");
            }
            else if (res.trim() === "not_owner") {
              alert("You can only delete your own post.");
            }
            else if (res.trim() === "not_found") {
              alert("Post not found.");
            }
            else {
              alert("Error: " + res);
            }
          })
          .catch(err => {
            alert("Network Error: " + err);
          });
        });
      });
    });

  if (closeModalBtn && modal) {
  closeModalBtn.addEventListener("click", () => {
    modal.style.display = "none";
  });
}

if (closeModalBtnBottom && modal) {
  closeModalBtnBottom.addEventListener("click", () => {
    modal.style.display = "none";
  });
}

if (modal) {
  modal.addEventListener("click", function(e) {
    if (e.target === modal) {
      modal.style.display = "none";
    }
  });
}
}

newsLink.addEventListener("click", e => {
  e.preventDefault();
  setActiveNav("news-link");

  if (!isUserLoggedIn()) {
    renderPage(restrictedHTML, "hide", () => {
      attachRestrictedEvents();
    });
    return;
  }

  checkFeatureAndOpen('career_opportunities', () => {
    renderPage(insightsHTML, "hide", () => {
      attachInsightsScripts();
    });
  });
});

const comgroupsLink = document.getElementById("comgroups-link");

comgroupsLink.addEventListener("click", e => {
  e.preventDefault();
  setActiveNav("comgroups-link");

  if (!isUserLoggedIn()) {
    renderPage(restrictedHTML, "hide", () => {
      attachRestrictedEvents();
    });
    return;
  }

  checkFeatureAndOpen('community_groups', () => {
    renderPage(communityHTML, "hide", () => {
      setTimeout(() => attachCommunityScripts(), 10);
    });
  });
});

function showFooter() {
    document.getElementById("main-footer").style.display = "block";
}

function hideFooter() {
    document.getElementById("main-footer").style.display = "none";
}

function loadHeaderUserInfo() {
    fetch("get_profile.php")
        .then(res => res.json())
        .then(data => {
            document.getElementById("headerUserName").textContent =
                data.name ?? "User";

            document.getElementById("headerUserPic").src =
                data.profile_pic && data.profile_pic !== ""
                ? data.profile_pic
                : "images/default.png";

            document.getElementById("userInfo").style.display = "flex";
            document.getElementById("authButtons").style.display = "none";
        })
        .catch(err => console.error("Header user info error:", err));
}

function updateHeaderUserInfo() {
    const authButtons = document.getElementById("authButtons");
    const userInfo = document.getElementById("userInfo");
    const nameSpan = document.getElementById("headerUserName");
    const picImg = document.getElementById("headerUserPic");
    const notifWrap = document.getElementById("headerNotification");

    if (isUserLoggedIn()) {
    userInfo.style.display = "flex";
    authButtons.style.display = "none";
    if (notifWrap) notifWrap.style.display = "flex";

    fetch("get_profile.php")
        .then(res => res.json())
        .then(data => {
            nameSpan.textContent = data.name || "User";
            picImg.src = data.profile_pic && data.profile_pic !== ""
                ? data.profile_pic
                : "images/default.png";
        });

    renderHeaderNotifications();
    attachHeaderNotificationEvents();
    attachNotificationInboxEvents();
    startNotificationPolling();

    } else {
    userInfo.style.display = "none";
    authButtons.style.display = "flex";
    if (notifWrap) notifWrap.style.display = "none";
    stopNotificationPolling();
}
}

document.addEventListener("click", function(e) {
  if (e.target && e.target.id === "headerLogoutBtn") {
    localStorage.removeItem('isLoggedIn');
    localStorage.removeItem('activeNav');
    localStorage.removeItem("afterRefreshGoProfile");
    stopNotificationPolling();

    fetch("logout.php").finally(() => {
      updateHeaderUserInfo();
      updateHeaderProfileVisibility();
      updateNavFeatureIndicators();

      setActiveNav("home-link");
      mainContent.innerHTML = homeHTML;
      showFooter();

      alert("You have been logged out.");
    });
  }
});

function setActiveNav(linkId) {
  document.querySelectorAll(".nav-menu a").forEach(a => a.classList.remove("active"));
  const el = document.getElementById(linkId);
  if (el) el.classList.add("active");
  localStorage.setItem("activeNav", linkId);
}

let loginCaptchaWidgetId = null;
let pendingRegisterFormData = null;

function onRecaptchaLoad() {}

function renderLoginRecaptcha() {
  if (typeof grecaptcha === "undefined") return;

  const container = document.getElementById("login-recaptcha");
  if (!container) return;

  container.innerHTML = "";
  loginCaptchaWidgetId = null;

  loginCaptchaWidgetId = grecaptcha.render("login-recaptcha", {
    sitekey: "6Ld6JWQsAAAAAF9UzwtjABB45RIN_up0zKS6rN8Y"
  });
}

function renderAuth(html, after) {
  const modal = document.getElementById("authModal");
  const content = document.getElementById("authModalContent");

  if (modal && content) {
    if (!modal.classList.contains("show")) {
      openAuthModal(html, after);
      return;
    }

    content.innerHTML = html;
    if (typeof after === "function") after();
    return;
  }

  mainContent.innerHTML = html;
  if (typeof after === "function") after();
}

function openAuthModal(html, afterOpen) {
  const modal = document.getElementById("authModal");
  const content = document.getElementById("authModalContent");
  const closeBtn = document.getElementById("authCloseBtn");
  if (!modal || !content) return;

  content.innerHTML = html;

  modal.classList.add("show");
  modal.setAttribute("aria-hidden", "false");

  function escClose(ev) {
    if (ev.key === "Escape") closeAuthModal();
  }

  if (closeBtn) closeBtn.onclick = closeAuthModal;

  modal.onclick = (ev) => {
    if (ev.target === modal) closeAuthModal();
  };

  document.addEventListener("keydown", escClose);

  if (typeof afterOpen === "function") afterOpen();

  modal._escClose = escClose;
}

function closeAuthModal() {
  const modal = document.getElementById("authModal");
  const content = document.getElementById("authModalContent");
  if (!modal || !content) return;

  modal.classList.remove("show");
  modal.setAttribute("aria-hidden", "true");

  if (modal._escClose) {
    document.removeEventListener("keydown", modal._escClose);
    modal._escClose = null;
  }

  content.innerHTML = "";
  loginCaptchaWidgetId = null;
}
</script>

<footer class="footer" id="main-footer">

    <div class="footer-container">

        <div class="footer-logo">
            <img src="images/bpcmal.png" alt="BPC Logo">
        </div>

        <div class="footer-section">
            <h3>Social Links</h3>
            <ul>
                <li>
                    <a href="https://www.facebook.com/share/17fDPXiuBM/" 
                       target="_blank" 
                       class="fb-link">
                        <i class="fab fa-facebook"></i> Facebook
                    </a>
                </li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>Supports</h3>
            <ul>
                <li><i class="fas fa-arrow-right"></i> FAQS</li>
                <li><i class="fas fa-arrow-right"></i> Privacy</li>
                <li><i class="fas fa-arrow-right"></i> Policies</li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>Contact Us</h3>
            <ul>
                <li>
                    <a 
                        href="https://www.google.com/maps/place/Bulacan+Polytechnic+College+Main+Campus/@14.8652646,120.8052324,17.34z/data=!4m15!1m8!3m7!1s0x339653df9591f975:0x588b619820775ce9!2sBulihan,+Malolos,+Bulacan!3b1!8m2!3d14.8646376!4d120.7967667!16s%2Fg%2F11h1llxsh!3m5!1s0x339653005d4b0979:0xe1d81c7a5b40b521!8m2!3d14.866816!4d120.8066565!16s%2Fg%2F11vqs7rr0b?entry=ttu&g_ep=EgoyMDI1MTEyMy4xIKXMDSoASAFQAw%3D%3D" 
                        target="_blank" 
                        style="text-decoration: none; color: inherit;">
                        <i class="fas fa-map-marker-alt"></i>
                        Bulihan, City of Malolos, Bulacan, Philippines
                    </a>
                </li>

                <li>
                    <i class="fas fa-phone"></i>
                    (012) 345 6789 / (012) 345 6789
                </li>

                <li>
                    <a 
                        href="mailto:alumni@alumnicapstone.com" 
                        style="text-decoration: none; color: inherit;">
                        <i class="fas fa-envelope"></i>
                        alumni@alumnicapstone.com
                    </a>
                </li>
            </ul>
        </div>

        <div class="footer-form">
           <form method="POST" style="width:100%;">
              <label>SUGGESTIONS</label>
              <textarea name="footer_message" placeholder="your message." required></textarea>
              <button class="footer-submit" type="submit">Submit</button>
           </form>

           <?php  
           if (isset($success_msg)) {
               echo "<p style='color:white; margin-top:10px;'>$success_msg</p>";
           }
           ?>
        </div>

    </div>

    <div class="footer-bottom">
        © 2025 BS IN INFORMATION SYSTEMS. All rights reserved.
    </div>

</footer>

<div id="authModal" class="auth-modal" aria-hidden="true">
  <div class="auth-box" role="dialog" aria-modal="true">
    <button id="authCloseBtn" class="auth-close" aria-label="Close">&times;</button>
    <div id="authModalContent" class="auth-content"></div>
  </div>
</div>

<div id="privacyModal" class="privacy-modal">
  <div class="privacy-box">
    <h3>Privacy & Terms Agreement</h3>

    <div class="privacy-content">
      <p>
        By publishing your profile, your name, program, graduation year,
        company, job title and profile photo will be visible to other alumni.
      </p>
      <p>
        You confirm that this information is accurate and you allow the system
        to display it publicly.
      </p>
    </div>

    <label style="display:flex; gap:10px; margin-top:10px;">
      <input type="checkbox" id="agreeCheck">
      I agree to the Privacy & Terms
    </label>

    <div class="privacy-buttons">
      <button id="confirmPublish">Agree & Publish</button>
      <button id="cancelPublish">Cancel</button>
    </div>
  </div>
</div>

<div id="unpostModal" class="privacy-modal" style="display:none;">
  <div class="privacy-box">
    <h3>Unpost Profile?</h3>

    <div class="privacy-content">
      <p>
        Are you sure you want to remove your profile from Explore Profiles?
      </p>
      <p>
        Other alumni will no longer be able to see your public profile.
      </p>
    </div>

    <div class="privacy-buttons">
      <button id="confirmUnpost">Yes, Unpost</button>
      <button id="cancelUnpost">No, Keep it Public</button>
    </div>
  </div>
</div>


<div id="registerConsentModal" class="register-consent-modal" aria-hidden="true">
  <div class="register-consent-box" role="dialog" aria-modal="true">
    <h3>Data Privacy and Research Consent</h3>

    <div class="register-consent-content">
      <p>
        By registering in the Alumni Information and Graduation Data Monitoring System, you agree to provide
        your personal, academic, and employment information for alumni records, tracking, communication, and research purposes.
      </p>

      <p>
        Information collected may include your name, student ID, program, campus, year graduated, email,
        contact details, and employment information.
      </p>

      <p>
        Your data will be used only for official school purposes such as alumni tracking, verification,
        communication, research, and improving institutional services.
      </p>

      <p>
        The institution will protect your data and allow access only to authorized personnel when necessary.
      </p>

      <p>
        You confirm that the information you provide is true and accurate. Profile information will only be visible
        to others if you choose to make it public.
      </p>

      <p>
        Your data will be stored securely and retained only as long as necessary for academic, research, and
        institutional purposes. When no longer needed, your data will be safely deleted or disposed of in accordance
        with the Data Privacy Act of 2012 (Republic Act No. 10173) and school policies.
      </p>

      <p>
        By clicking <strong>Agree and Continue</strong>, you confirm that you understand and accept this consent.
        If you do not agree, you may cancel the registration.
      </p>
    </div>

    <label class="register-consent-check">
      <input type="checkbox" id="registerConsentCheck">
      <span>I have read and understood the data privacy and research consent, and I agree to proceed with registration.</span>
    </label>

    <div class="register-consent-actions">
      <button type="button" class="btn cancel" id="registerConsentCancel">Cancel</button>
      <button type="button" class="btn create" id="registerConsentConfirm">Agree and Continue</button>
    </div>
  </div>
</div>

<div id="notifInboxModal" class="auth-modal" aria-hidden="true">
  <div class="auth-box" style="width:min(700px,96vw);">
    <button type="button" id="notifInboxCloseBtn" class="auth-close">&times;</button>
    <div class="auth-content">
      <h2 style="margin-top:10px;color:#175515;">Notification Inbox</h2>
      <div id="notifInboxList">
        <div class="notif-empty">Loading...</div>
      </div>
    </div>
  </div>
</div>

</body>
</html>