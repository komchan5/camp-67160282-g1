<!Doctype html>
<html>
    <head>
        <title>ส่วนหัวของ html</title>
        <link rel="stylesheet" href="css/bootstrap.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Sarabun:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: "Sarabun", sans-serif;
            }
        </style>
    </head>
    <body>
        <div class="container mt-4">
            <h1>Workshop #HTML - FORM</h1>
            <form>
                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="fname">ชื่อ</label>
                    </div>
                    <div class="col">
                        <input id="fname" class="form-control">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="lname">สกุล</label>
                    </div>
                    <div class="col">
                        <input id="lname" class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="dob">วันเดือนปีเกิด</label>
                    </div>
                    <div class="col">
                        <input type="date" id="dob" class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label>เพศ</label>
                    </div>
                    <div class="col">
                        <input type="radio" name="gender" id="male" value="male"> <label for="male">ชาย</label>
                        &nbsp;
                        <input type="radio" name="gender" id="female" value="female"> <label for="female">หญิง</label>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="photo">รูป</label>
                    </div>
                    <div class="col">
                        <input type="file" id="photo" class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="address">ที่อยู่</label>
                    </div>
                    <div class="col">
                        <textarea id="address" class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="favcolor">สีที่ชอบ</label>
                    </div>
                    <div class="col">
                        <input type="color" id="favcolor" class="form-control form-control-color">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="music">แนวเพลงที่ชอบ</label>
                    </div>
                    <div class="col">
                        <select id="music" class="form-control">
                            <option value="">-- เลือกแนวเพลง --</option>
                            <option value="pop">Pop</option>
                            <option value="rock">Rock</option>
                            <option value="jazz">Jazz</option>
                            <option value="hiphop">Hip-Hop</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        </div>
                    <div class="col">
                        <input type="checkbox" id="consent">
                        <label for="consent">ยินยอมให้ข้อมูล</label>
                    </div>
                </div>

                <div class="row mt-4 mb-5">
                    <div class="col-sm-12 col-md-4"></div>
                    <div class="col">
                        <button type="reset" class="btn btn-light border">ยกเลิก</button>
                        <button type="submit" class="btn btn-success">บันทึก</button>
                    </div>
                </div>

            </form>
        </div>
    </body>   
</html>