<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>Document</title>
    <link rel="stylesheet" href="assets/mystyle.css" />
</head>


<body>
    <div class="form-box">
        <div class="spongebob-eyes">
            <div class="eye"><div class="pupil"></div></div>
            <div class="eye"><div class="pupil"></div></div>
        </div>
        <h1>Workshop #HTML-FORM</h1>
        <form>
            <table >
                <tr>
                    <td class="col">
                        ชื่อ
                    </td>
                    <td class="col2">
                        <input type="text" name="fname" />
                    </td>
                </tr>
                <tr>
                    <td class="col">
                        สกุล
                    </td>
                    <td class="col2">
                        <input type="text" name="lname" />
                    </td>
                </tr>
                <tr>
                    <td class="col">
                        วัน/เดือน/ปีเกิด
                    </td>
                    <td class="col2">
                        <input type="date" name="bod" />
                    </td>
                </tr>
                <tr>
                    <td class="col">
                        อายุ
                    </td>
                    <td class="col2">
                        <input type="number" name="age" />
                    </td>
                </tr>
                <tr>
                    <td class="col">
                        เพศ
                    </td>
                    <td>
                        <input type="radio" id="radio-m" value="m" name="gender" />
                        <label for="radio-m" class="col2">ชาย</label>
                        <input type="radio" id="radio-f" value="f" name="gender" />
                        <label for="radio-f" class="col2">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td class="col">
                        รูป
                    </td>
                    <td class="col2">
                        <input type="file" name="picture" />
                    </td>
                </tr>
                <tr>
                    <td class="col">
                        ที่อยู่
                    </td>
                    <td class="col2">
                        <textarea rows="5"></textarea>
                    </td>
                </tr>
                <tr>
                    <td class="col">
                        สีที่ชอบ
                    </td>
                    <td>
                        <select class="col2">
                            <option class="col2">สีแดง</option>
                            <option class="col2">สีน้ำเงิน</option>
                            <option class="col2">สีเหลือง</option>
                            <option class="col2">สีเขียว</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="col">
                        แนวเพลงที่ชอบ
                    </td>
                    <td>
                        <input type="radio" id="radio-s1" value="s1" name="song" />
                        <label for="radio-s1" class="col2">เพื่อชีวิต</label>
                        <input type="radio" id="radio-s2" value="s2" name="song" />
                        <label for="radio-s2" class="col2">ลูกทุ่ง</label>
                        <input type="radio" id="radio-s3" value="s3" name="song" />
                        <label for="radio-s3" class="col2">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="checkbox" id="checkbox-1" name="consent" />
                        <label for="checkbox-1" class="col2">ยินยอมให้เก็บข้อมูล</label>
                    </td>
                </tr>

                <tr>
                    <td class="col2">
                        <input type="reset">
                    </td>
                    <td class="col2">
                        <input type="Submit">
                    </td>
                </tr>
            </table>

        </form>
        <div class="spongebob-clothes">
            <div class="shirt">
                <div class="collar left"></div>
                <div class="collar right"></div>
                <div class="tie"></div>
            </div>
            <div class="pants">
                <div class="belt"></div>
            </div>
        </div>
    </div>
</body>

</html>
