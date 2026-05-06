function get_value() {
  var select = document.getElementById("location");
  var value = select.value;
  if (value == 1) {
    document.getElementById('2_pulse').setAttribute('id', 'is_pulse');
    document.getElementById('college_pulse').id = '1_pulse';
  } else {
    document.getElementById('1_pulse').setAttribute('id', 'college_pulse');
    document.getElementById('is_pulse').id = '2_pulse';
  }
}

function get_ground() {
  var select = document.getElementById("location");
  var value = select.value;

  switch (value) {
    case "1":
      $("#1").attr("id", "entrance_pulse");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "2":
      $("#entrance_pulse").attr("id", "1");
      $("#2").attr("id", "wa_pulse");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "3":
      $("#3").attr("id", "lobby_pulse");
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      for (var i = 1; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A1":
      $("#entrance_pulse").attr("id", "1");
      $("#3").attr("id", "lobby_pulse");
      $("#wa_pulse").attr("id", "2");
      $("#A1").attr("id", "A1_pulse");
      $("#A2_pulse").attr("id", "A2_pulse");
      for (var i = 3; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A2":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      $("#A1_pulse").attr("id", "A1");
      $("#A2").attr("id", "A2_pulse");
      for (var i = 3; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A3":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      $("#A1_pulse").attr("id", "A1");
      $("#A2_pulse").attr("id", "A2");
      $("#A3").attr("id", "A3_pulse");
      for (var i = 4; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A4":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 3; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A4").attr("id", "A4_pulse");
      for (var i = 5; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A5":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 4; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A5").attr("id", "A5_pulse");
      for (var i = 6; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A6":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 5; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A6").attr("id", "A6_pulse");
      for (var i = 7; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A7":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 6; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A7").attr("id", "A7_pulse");
      for (var i = 8; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A8":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 7; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A8").attr("id", "A8_pulse");
      for (var i = 9; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A9":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 8; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A9").attr("id", "A9_pulse");
      for (var i = 10; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A10":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 9; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A10").attr("id", "A10_pulse");
      for (var i = 11; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A11":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 10; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A11").attr("id", "A11_pulse");
      for (var i = 12; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A12":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 11; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A12").attr("id", "A12_pulse");
      for (var i = 13; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A13":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 12; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A13").attr("id", "A13_pulse");
      for (var i = 14; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A14":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 13; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A14").attr("id", "A14_pulse");
      for (var i = 15; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A15":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 14; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A15").attr("id", "A15_pulse");
      for (var i = 16; i <= 18; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      break;
    case "A16":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 15; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A16").attr("id", "A16_pulse");
      $("#A17_pulse").attr("id", "A17");
      $("#A18_pulse").attr("id", "A18");
      break;
    case "A17":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 16; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A17").attr("id", "A17_pulse");
      $("#A18_pulse").attr("id", "A18");
      break;
    case "A18":
      $("#entrance_pulse").attr("id", "1");
      $("#wa_pulse").attr("id", "2");
      $("#lobby_pulse").attr("id", "3");
      for (var i = 1; i <= 17; i++) {
        $("#A" + i + "_pulse").attr("id", "A" + i);
      }
      $("#A18").attr("id", "A18_pulse");
      break;
  }
}

function get_2ndfloor() {
  var select = document.getElementById("location");
  var value = select.value;

  switch (value) {
    case "B1":
      $("#B1").attr("id", "B1_pulse");
      for (var i = 2; i <= 10; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      break;
    case "B2":
      $("#B1_pulse").attr("id", "B1");
      $("#B2").attr("id", "B2_pulse");
      for (var i = 3; i <= 10; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      break;
    case "B3":
      $("#B1_pulse").attr("id", "B1");
      $("#B2_pulse").attr("id", "B2");
      $("#B3").attr("id", "B2_pulse");
      for (var i = 4; i <= 10; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      break;
    case "B4":
      for (var i = 1; i <= 3; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      $("#B4").attr("id", "B4_pulse");
      for (var i = 5; i <= 10; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      break;
    case "B5":
      for (var i = 1; i <= 4; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      $("#B5").attr("id", "B5_pulse");
      for (var i = 6; i <= 10; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      break;
    case "B6":
      for (var i = 1; i <= 5; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      $("#B6").attr("id", "B6_pulse");
      for (var i = 7; i <= 10; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      break;
    case "B7":
      for (var i = 1; i <= 6; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      $("#B6").attr("id", "B6_pulse");
      for (var i = 8; i <= 10; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      break;
    case "B8":
      for (var i = 1; i <= 7; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      $("#B8").attr("id", "B8_pulse");
      $("#B9_pulse").attr("id", "B9");
      $("#B10_pulse").attr("id", "B10");
      break;
    case "B9":
      for (var i = 1; i <= 8; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      $("#B9").attr("id", "B9_pulse");
      $("#B10_pulse").attr("id", "B10");
      break;
    case "B10":
      for (var i = 1; i <= 9; i++) {
        $("#B" + i + "_pulse").attr("id", "B" + i);
      }
      $("#B10").attr("id", "B10_pulse");
      break;
  }
}

function get_3rdfloor() {
  var select = document.getElementById("location");
  var value = select.value;

  switch (value) {
    case "C1":
      $("#C1").attr("id", "C1_pulse");
      for (var i = 2; i <= 10; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      break;
    case "C2":
      $("#C1_pulse").attr("id", "C1");
      $("#C2").attr("id", "C2_pulse");
      for (var i = 3; i <= 10; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      break;
    case "C3":
      $("#C1_pulse").attr("id", "C1");
      $("#C2_pulse").attr("id", "C2");
      $("#C3").attr("id", "C2_pulse");
      for (var i = 4; i <= 10; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      break;
    case "C4":
      for (var i = 1; i <= 3; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      $("#C4").attr("id", "C4_pulse");
      for (var i = 5; i <= 10; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      break;
    case "C5":
      for (var i = 1; i <= 4; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      $("#C5").attr("id", "C5_pulse");
      for (var i = 6; i <= 10; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      break;
    case "C6":
      for (var i = 1; i <= 5; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      $("#C6").attr("id", "C6_pulse");
      for (var i = 7; i <= 10; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      break;
    case "C7":
      for (var i = 1; i <= 6; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      $("#C6").attr("id", "C6_pulse");
      for (var i = 8; i <= 10; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      break;
    case "C8":
      for (var i = 1; i <= 7; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      $("#C8").attr("id", "C8_pulse");
      $("#C9_pulse").attr("id", "C9");
      break;
    case "C9":
      for (var i = 1; i <= 8; i++) {
        $("#C" + i + "_pulse").attr("id", "C" + i);
      }
      $("#C9").attr("id", "C9_pulse");
      break;
  }
}

function get_4thfloor() {
  var select = document.getElementById("location");
  var value = select.value;

  switch (value) {
    case "D1":
      $("#D1").attr("id", "D1_pulse");
      for (var i = 2; i <= 10; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      break;
    case "D2":
      $("#D2_pulse").attr("id", "D2");
      $("#D2").attr("id", "D2_pulse");
      for (var i = 3; i <= 10; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      break;
    case "D3":
      $("#D1_pulse").attr("id", "D1");
      $("#D2_pulse").attr("id", "D2");
      $("#D3").attr("id", "D3_pulse");
      for (var i = 4; i <= 10; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      break;
    case "D4":
      for (var i = 1; i <= 3; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      $("#D4").attr("id", "D4_pulse");
      for (var i = 5; i <= 10; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      break;
    case "D5":
      for (var i = 1; i <= 4; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      $("#D5").attr("id", "D5_pulse");
      for (var i = 6; i <= 10; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      break;
    case "D6":
      for (var i = 1; i <= 5; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      $("#D6").attr("id", "D6_pulse");
      for (var i = 7; i <= 10; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      break;
    case "D7":
      for (var i = 1; i <= 6; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      $("#D7").attr("id", "D7_pulse");
      for (var i = 8; i <= 10; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      break;
    case "D8":
      for (var i = 1; i <= 7; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      $("#D8").attr("id", "D8_pulse");
      $("#D9_pulse").attr("id", "D9");
      break;
    case "D9":
      for (var i = 1; i <= 8; i++) {
        $("#D" + i + "_pulse").attr("id", "D" + i);
      }
      $("#D9").attr("id", "D9_pulse");
      break;
  }
}

function get_is() {
  var select = document.getElementById("location");
  var value = select.value;

  switch (value) {
    case "1":
      $("#is_entrance").attr("id", "is_entrance_pulse");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1_pulse").attr("id", "E1");
      $("#E2_pulse").attr("id", "E2");
      $("#E3_pulse").attr("id", "E3");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "2":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit").attr("id", "is_exit_pulse");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1_pulse").attr("id", "E1");
      $("#E2_pulse").attr("id", "E2");
      $("#E3_pulse").attr("id", "E3");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "3":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc").attr("id", "is_cc_pulse");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1_pulse").attr("id", "E1");
      $("#E2_pulse").attr("id", "E2");
      $("#E3_pulse").attr("id", "E3");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "4":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh").attr("id", "is_fh_pulse");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1_pulse").attr("id", "E1");
      $("#E2_pulse").attr("id", "E2");
      $("#E3_pulse").attr("id", "E3");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "5":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr").attr("id", "is_cr_pulse");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1_pulse").attr("id", "E1");
      $("#E2_pulse").attr("id", "E2");
      $("#E3_pulse").attr("id", "E3");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "6":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field").attr("id", "is_field_pulse");
      $("#E1_pulse").attr("id", "E1");
      $("#E2_pulse").attr("id", "E2");
      $("#E3_pulse").attr("id", "E3");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "E1":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1").attr("id", "E1_pulse");
      $("#E2_pulse").attr("id", "E2");
      $("#E3_pulse").attr("id", "E3");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "E2":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1_pulse").attr("id", "E1");
      $("#E2").attr("id", "E2_pulse");
      $("#E3_pulse").attr("id", "E3");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "E3":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1_pulse").attr("id", "E1");
      $("#E2_pulse").attr("id", "E2");
      $("#E3").attr("id", "E3_pulse");
      $("#E4_pulse").attr("id", "E4");
      break;
    case "E4":
      $("#is_entrance_pulse").attr("id", "is_entrance");
      $("#is_exit_pulse").attr("id", "is_exit");
      $("#is_cc_pulse").attr("id", "is_cc");
      $("#is_fh_pulse").attr("id", "is_fh");
      $("#is_cr_pulse").attr("id", "is_cr");
      $("#is_field_pulse").attr("id", "is_field");
      $("#E1_pulse").attr("id", "E1");
      $("#E2_pulse").attr("id", "E2");
      $("#E3_pulse").attr("id", "E3");
      $("#E4").attr("id", "E4_pulse");
      break;
  }
}