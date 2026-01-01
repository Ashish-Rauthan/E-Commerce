<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
         .float-whatsapp {
  position: fixed;
  bottom: 100px;
  right: 30px;
  width: 60px;
  height: 60px;
  background-color: #25D366;
  color: #FFF;
  border-radius: 50%;
  text-align: center;
  font-size: 30px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
  animation: pulse 2s infinite;
  text-decoration: none !important;
}

.float-whatsapp:hover {
  background-color: #128C7E;
  transform: scale(1.1);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
}

.float-whatsapp i {
  margin: 0;
}
@media (max-width: 768px) {
  .float-whatsapp {
    width: 50px;
    height: 50px;
    font-size: 25px;
    bottom: 100px;
    right: 20px;
  }
}
    </style>
</head>
<body>
     <a href="https://wa.me/+917055570606" class="float-whatsapp" target="_blank" rel="noopener noreferrer">
  <i class="fab fa-whatsapp fa-lg"></i>
</a>
</body>
</html>