<?php
require_once('defines.php');

class Node {
  const rollNumberRegex = '/([0-9]+)(\/([a-zA-Z]+\/[0-9]{2}))/';
  private $classId;
  private $teacher;
  private $subjectCode;
  private $section;
  private $year;
  private $semester;
  private $startRoll;
  private $endRoll;
  private $numberOfDays;
  private $records = array();
  private $attendanceEvents = array();

  function __construct() {
    $a = func_get_args();
    $i = func_num_args();
    if (method_exists($this,$f='__construct'.$i)) {
      call_user_func_array(array($this,$f),$a);
    }
  }

  function __construct7($code,$teacher_uid,$year,$semester,$section,$start,$end) {
    $this->setCode($code);
    $this->setTeacher($teacher_uid);
    $this->setYear($year);
    $this->setSemester($semester);
    $this->setSection($section);
    $this->setStartRoll($start);
    $this->setEndRoll($end);
    $this->setDays(0);
    $this->initRecords($start,$end);
    if($this->saveNewClass() === false) {
      echo false;
    }
  }

  public function retrieveObject($code,$section,$year) {
    $con = connectTo();
    $stmt = $con->prepare('SELECT uid, teacher_uid, code, year, semester, section, start_roll, end_roll, days FROM classes WHERE code = ? AND section = ? AND year = ? LIMIT 1');
    if(!$stmt) return false;
    $stmt->bind_param('sss', $code, $section, $year);
    $stmt->execute();
    $result = $stmt->get_result();
    if(!$result || $result->num_rows !== 1) {
      $stmt->close();
      $con->close();
      return false;
    }
    $row = $result->fetch_assoc();
    $stmt->close();
    $con->close();
    return $this->loadFromRow($row);
  }

  public function retrieveObjecti($class_id,$teacher_uid) {
    $con = connectTo();
    $stmt = $con->prepare('SELECT uid, teacher_uid, code, year, semester, section, start_roll, end_roll, days FROM classes WHERE uid = ? AND teacher_uid = ? LIMIT 1');
    if(!$stmt) return false;
    $stmt->bind_param('ii', $class_id, $teacher_uid);
    $stmt->execute();
    $result = $stmt->get_result();
    if(!$result || $result->num_rows !== 1) {
      $stmt->close();
      $con->close();
      return false;
    }
    $row = $result->fetch_assoc();
    $stmt->close();
    $con->close();
    return $this->loadFromRow($row);
  }

  private function loadFromRow($row) {
    $this->classId = intval($row['uid']);
    $this->teacher = intval($row['teacher_uid']);
    $this->subjectCode = $row['code'];
    $this->year = $row['year'];
    $this->semester = $row['semester'];
    $this->section = $row['section'];
    $this->startRoll = $row['start_roll'];
    $this->endRoll = $row['end_roll'];
    $this->numberOfDays = intval($row['days']);
    $this->loadRecords();
    return $this;
  }

  public function initRecords($start,$end) {
    if(verify(ROLL,$start) === false) return false;
    if(verify(ROLL,$end) === false) return false;
    $s = preg_replace(self::rollNumberRegex,"$1",$start);
    $e = preg_replace(self::rollNumberRegex,"$1",$end);
    $type = preg_replace(self::rollNumberRegex,"$2",$start);
    foreach(range($s,$e) as $d) {
      $this->records[$d.$type] = array('present'=>0,'timeline'=>array());
    }
    return true;
  }

  private function loadRecords() {
    $this->records = array();
    $con = connectTo();
    $stmt = $con->prepare('SELECT roll, present_count FROM class_students WHERE class_uid = ? ORDER BY roll ASC');
    if($stmt) {
      $stmt->bind_param('i', $this->classId);
      $stmt->execute();
      $result = $stmt->get_result();
      while($row = $result->fetch_assoc()) {
        $this->records[$row['roll']] = array('present'=>intval($row['present_count']),'timeline'=>array());
      }
      $stmt->close();
    }
    $stmt = $con->prepare('SELECT roll, timestamp, present FROM attendance_events WHERE class_uid = ? ORDER BY timestamp ASC');
    if($stmt) {
      $stmt->bind_param('i', $this->classId);
      $stmt->execute();
      $result = $stmt->get_result();
      while($row = $result->fetch_assoc()) {
        if(!isset($this->records[$row['roll']])) {
          $this->records[$row['roll']] = array('present'=>0,'timeline'=>array());
        }
        $this->records[$row['roll']]['timeline'][intval($row['timestamp'])] = intval($row['present']);
      }
      $stmt->close();
    }
    $con->close();
  }

  public function deleteNode() {
    if(!$this->classId) return false;
    $con = connectTo();
    $con->begin_transaction();
    $success = true;
    $stmt = $con->prepare('DELETE FROM attendance_events WHERE class_uid = ?');
    if($stmt) {
      $stmt->bind_param('i', $this->classId);
      $success = $success && $stmt->execute();
      $stmt->close();
    }
    $stmt = $con->prepare('DELETE FROM class_students WHERE class_uid = ?');
    if($stmt) {
      $stmt->bind_param('i', $this->classId);
      $success = $success && $stmt->execute();
      $stmt->close();
    }
    $stmt = $con->prepare('DELETE FROM classes WHERE uid = ? AND teacher_uid = ?');
    if($stmt) {
      $stmt->bind_param('ii', $this->classId, $this->teacher);
      $success = $success && $stmt->execute();
      $stmt->close();
    }
    if($success) {
      $con->commit();
      $con->close();
      return true;
    }
    $con->rollback();
    $con->close();
    return false;
  }

  private function saveNewClass() {
    $con = connectTo();
    $stmt = $con->prepare('INSERT INTO classes (teacher_uid, code, year, section, semester, start_roll, end_roll, days) VALUES (?, ?, ?, ?, ?, ?, ?, 0)');
    if(!$stmt) {
      $con->close();
      return false;
    }
    $stmt->bind_param('issssss', $this->teacher, $this->subjectCode, $this->year, $this->section, $this->semester, $this->startRoll, $this->endRoll);
    if(!$stmt->execute()) {
      $stmt->close();
      $con->close();
      return false;
    }
    $this->classId = $con->insert_id;
    $stmt->close();

    $stmt = $con->prepare('INSERT INTO class_students (class_uid, roll, present_count) VALUES (?, ?, 0)');
    if(!$stmt) {
      $con->close();
      return false;
    }
    foreach($this->records as $roll => $data) {
      $stmt->bind_param('is', $this->classId, $roll);
      if(!$stmt->execute()) {
        $stmt->close();
        $con->close();
        return false;
      }
    }
    $stmt->close();
    $con->close();
    return true;
  }

  public function saveNode() {
    if(!$this->classId) return false;
    $con = connectTo();
    $con->begin_transaction();
    $success = true;

    $stmt = $con->prepare('UPDATE classes SET days = ? WHERE uid = ? AND teacher_uid = ?');
    if($stmt) {
      $stmt->bind_param('iii', $this->numberOfDays, $this->classId, $this->teacher);
      $success = $success && $stmt->execute();
      $stmt->close();
    }

    $stmt = $con->prepare('UPDATE class_students SET present_count = ? WHERE class_uid = ? AND roll = ?');
    if($stmt) {
      foreach($this->records as $roll => $data) {
        $present = intval($data['present']);
        $stmt->bind_param('iis', $present, $this->classId, $roll);
        $success = $success && $stmt->execute();
      }
      $stmt->close();
    }

    $stmt = $con->prepare('INSERT INTO attendance_events (class_uid, roll, timestamp, present) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE present = VALUES(present)');
    if($stmt) {
      foreach($this->attendanceEvents as $event) {
        $present = intval($event['present']);
        $stmt->bind_param('isii', $this->classId, $event['roll'], $event['timestamp'], $present);
        $success = $success && $stmt->execute();
      }
      $stmt->close();
    }

    if($success) {
      $con->commit();
      $con->close();
      return true;
    }
    $con->rollback();
    $con->close();
    return false;
  }

  public function saveNodei($class_id) {
    if(!$class_id) return false;
    $con = connectTo();
    $stmt = $con->prepare('UPDATE classes SET code = ?, year = ?, section = ?, semester = ? WHERE uid = ? AND teacher_uid = ?');
    if(!$stmt) {
      $con->close();
      return false;
    }
    $stmt->bind_param('sssiis', $this->subjectCode, $this->year, $this->section, $this->semester, $class_id, $this->teacher);
    $success = $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    $con->close();
    return $success && $affected >= 0;
  }

  public function isPresent($rollNumber,$newPresents) {
    if(isset($this->records[$rollNumber]))
      return ($this->records[$rollNumber]['present'] < $newPresents) ? 1 : 0;
    return false;
  }

  public function deleteRoll($rollNumber) {
    if(!isset($this->records[$rollNumber]) || !$this->classId) return false;
    $con = connectTo();
    $stmt = $con->prepare('DELETE FROM class_students WHERE class_uid = ? AND roll = ?');
    $stmt->bind_param('is', $this->classId, $rollNumber);
    $success = $stmt->execute();
    $stmt->close();
    $stmt = $con->prepare('DELETE FROM attendance_events WHERE class_uid = ? AND roll = ?');
    $stmt->bind_param('is', $this->classId, $rollNumber);
    $success = $success && $stmt->execute();
    $stmt->close();
    $con->close();
    if($success) {
      unset($this->records[$rollNumber]);
      return true;
    }
    return false;
  }

  public function getTeacherID() {
    return $this->teacher;
  }

  public function getTeacherName() {
    $con = connectTo();
    $stmt = $con->prepare('SELECT name FROM teacher WHERE uid = ?');
    $stmt->bind_param('i', $this->getTeacherID());
    $stmt->execute();
    $result = $stmt->get_result();
    $name = '';
    if($result && $row = $result->fetch_assoc()) {
      $name = $row['name'];
    }
    $stmt->close();
    $con->close();
    return $name;
  }

  public function getCode() {
    return $this->subjectCode;
  }

  public function getYear() {
    return $this->year;
  }

  public function getSemester() {
    return $this->semester;
  }

  public function getSection() {
    return $this->section;
  }

  public function getDays() {
    return intval($this->numberOfDays);
  }

  public function getPercent($rollNumber) {
    return isset($this->records[$rollNumber]) && $this->getDays() > 0 ? (100 * ($this->records[$rollNumber]['present'] / $this->getDays())) : false;
  }

  public function getTimeline($rollNumber) {
    return isset($this->records[$rollNumber]) ? $this->records[$rollNumber]['timeline'] : false;
  }

  public function getRecords() {
    return $this->records;
  }

  public function setTeacher($val) {
    $this->teacher = intval($val);
  }

  public function setCode($val) {
    $this->subjectCode = $val;
  }

  public function setYear($val) {
    $this->year = $val;
  }

  public function setSemester($val) {
    $this->semester = $val;
  }

  public function setSection($val) {
    $this->section = $val;
  }

  public function setDays($val) {
    $this->numberOfDays = intval($val);
  }

  public function setStartRoll($val) {
    $this->startRoll = $val;
  }

  public function setEndRoll($val) {
    $this->endRoll = $val;
  }

  public function setPresence($rollNumber,$newPresents,$timestamp) {
    if(isset($this->records[$rollNumber])) {
      $present = $this->isPresent($rollNumber,$newPresents);
      $this->records[$rollNumber]['timeline'][intval($timestamp)] = $present;
      $this->records[$rollNumber]['present'] = intval($newPresents);
      $this->attendanceEvents[] = array('roll'=>$rollNumber,'timestamp'=>intval($timestamp),'present'=>$present);
      return true;
    }
    return false;
  }
}
?>