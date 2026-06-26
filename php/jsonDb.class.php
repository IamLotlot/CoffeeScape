<?php 
/* 
 * JSON Class 
 * This class is used for json file related (connect, insert, update, and delete) operations 
 * @author    CodexWorld.com 
 * @url        http://www.codexworld.com 
 * @license    http://www.codexworld.com/license 
 */ 
class Json{ 
    private $jsonFile = "json_db.json"; 
     
 
    public function getRows(){ 
        if(file_exists($this->jsonFile)){ 
            $jsonData = file_get_contents($this->jsonFile); 
            $data = json_decode($jsonData, true); 
             
            if(!empty($data)){ 
                usort($data, function($a, $b) { 
                    return $b['id'] - $a['id']; 
                }); 
            } 
             
            return !empty($data)?$data:false; 
        } 
        return false; 
    }
		
	 public function logIn($email, $password){ 
        $jsonData = file_get_contents($this->jsonFile); 
        $data = json_decode($jsonData, true); 
        $singleData = array_filter($data, function ($var) use ($email, $password) { 
            return (!empty($var['email']) && $var['email'] == $email && $var['password'] == $password && $var['status'] == "approved"); 
            //inserting data in online database
            //include "online.php";
        }); 
        $singleData = @array_values($singleData)[0]; 
        return !empty($singleData)?$singleData:false; 
    } 
	
	public function isEmailExist($email, $staus){ 
        $jsonData = file_get_contents($this->jsonFile); 
        $data = json_decode($jsonData, true); 
        $singleData = array_filter($data, function ($var) use ($email, $staus) { 
            return (!empty($var['email']) && $var['email'] == $email && $var['status'] == $staus); 
        }); 
        $singleData = @array_values($singleData)[0]; 
        return !empty($singleData)?true:false; 
    } 
	
	public function checkCode($email, $password, $code){ 
		$jsonData = file_get_contents($this->jsonFile); 
        $data = json_decode($jsonData, true); 
        $singleData = array_filter($data, function ($var) use ($email, $code, $password) { 
            return (!empty($var['email']) && $var['email'] == $email && $var['code'] == $code && $var['password'] == $password); 
        }); 
        $singleData = @array_values($singleData)[0]; 
        if(!empty($singleData)){
			return $this->updateStatus($email, $password);
		}else{
			return false;
		}
	}
	
	public function updateStatus($email, $password){ 
        if(!empty($password) && !empty($email)){ 
            $jsonData = file_get_contents($this->jsonFile); 
            $data = json_decode($jsonData, true); 
             
            foreach ($data as $key => $value) { 
                if ($value['email'] == $email && $value['password'] == $password) { 
					$data[$key]['status'] = "approved"; 
                } 
            } 
            $update = file_put_contents($this->jsonFile, json_encode($data)); 
             
            return $update?true:false; 
        }else{ 
            return false; 
        } 
    }
     
    public function getSingle($id){ 
        $jsonData = file_get_contents($this->jsonFile); 
        $data = json_decode($jsonData, true); 
        $singleData = array_filter($data, function ($var) use ($id) { 
            return (!empty($var['id']) && $var['id'] == $id); 
        }); 
        $singleData = @array_values($singleData)[0]; 
        return !empty($singleData)?$singleData:false; 
    } 
     
    public function insert($newData){ 
        if(!empty($newData)){ 
            $id = time(); 
            $newData['id'] = $id; 
             
            $jsonData = file_get_contents($this->jsonFile); 
            $data = json_decode($jsonData, true); 
             
            $data = !empty($data)?array_filter($data):$data; 
            if(!empty($data)){ 
                array_push($data, $newData); 
            }else{ 
                $data[] = $newData; 
            } 
            $insert = file_put_contents($this->jsonFile, json_encode($data)); 
             
            return $insert?$id:false; 
        }else{ 
            return false; 
        } 
    } 
     
    public function update($upData, $email){ 
        if(!empty($upData) && is_array($upData) && !empty($email)){ 
            $jsonData = file_get_contents($this->jsonFile); 
            $data = json_decode($jsonData, true); 
             
            foreach ($data as $key => $value) { 
                if ($value['email'] == $email) { 
                    if(isset($upData['password'])){ 
                        $data[$key]['password'] = $upData['password']; 
                    }
					if(isset($upData['code'])){ 
                        $data[$key]['code'] = $upData['code']; 
                    } 
                    
                } 
            } 
            $update = file_put_contents($this->jsonFile, json_encode($data)); 
             
            return $update?true:false; 
        }else{ 
            return false; 
        } 
    } 
     
    public function delete($id){ 
        $jsonData = file_get_contents($this->jsonFile); 
        $data = json_decode($jsonData, true); 
             
        $newData = array_filter($data, function ($var) use ($id) { 
            return ($var['id'] != $id); 
        }); 
        $delete = file_put_contents($this->jsonFile, json_encode($newData)); 
        return $delete?true:false; 
    } 
}