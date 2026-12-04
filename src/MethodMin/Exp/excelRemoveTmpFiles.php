<?php

namespace Inilim\Tool\Method\Exp{function excelRemoveTmpFiles($pathToFileOrZip):int{$zip=\Inilim\Tool\Method\Zip\getObjFrom($pathToFileOrZip);if($zip===null){return 0;}$zipPathToFile=\Inilim\Tool\Method\Path\normalize($zip -> filename);unset($zip);$fileInfo=\Inilim\Tool\Method\Path\normalize(\sys_get_temp_dir().'/inilim-tools-excel-'.\md5($zipPathToFile).'.tmp');if(!\Inilim\Tool\Method\FS\isFile($fileInfo)){return 0;}$count=0;\Inilim\Tool\Method\Other\tryCallWithErrHandler(static function()use($fileInfo,&$count){$aInfo=\Inilim\Tool\Method\File\json($fileInfo);if(!\is_array($aInfo)||!\is_array($aInfo['item']?? null)){$count++;\Inilim\Tool\Method\File\delete($fileInfo);return;}$items=$aInfo['item'];unset($aInfo);$count=0;$files=[];foreach($items as $item){$file=(string) $item['path_to_file']?? '';if(\Inilim\Tool\Method\FS\isFile($file)){$files[]=$file;$count++;}}unset($items,$item,$file);$files[]=$fileInfo;$count++;\Inilim\Tool\Method\File\delete($files);},null);return $count;}}namespace Inilim\Tool\Method\File{if(!\Inilim\Tool\File::__definedIfNot('delete')){
    function delete($paths):bool{$paths=\is_array($paths)?$paths:\func_get_args();$success=true;foreach($paths as $path){try{if(@\unlink($path)){\clearstatcache(false,$path);}else{$success=false;}}catch(\ErrorException $e){$success=false;}}return $success;}
    }if(!\Inilim\Tool\File::__definedIfNot('get')){
    function get(string $pathToFile,int $offset=0,?int $length=null,bool $useIncludePath=false,bool $throw=false,$context=null,?array $contextParams=null):array{$args=['pathToFile'=>$pathToFile,'offset'=>$offset,'length'=>$length,'useIncludePath'=>$useIncludePath,'context'=>$context,'contextParams'=>$contextParams,'result'=>null,'exception'=>null,'errors'=>null,'http_response_header'=>null];\Inilim\Tool\Method\Other\tryCallWithErrHandler(static function()use(&$args){if(\is_array($args['context'])){if($args['contextParams']===null){$args['context']=\stream_context_create($args['context']);}else{$args['context']=\stream_context_create($args['context'],$args['contextParams']);}}if($args['length']===null){$args['result']=\file_get_contents($args['pathToFile'],$args['useIncludePath'],$args['context'],$args['offset']);}else{$args['result']=\file_get_contents($args['pathToFile'],$args['useIncludePath'],$args['context'],$args['offset'],$args['length']);}$nameHRH='http_response_header';if(\Inilim\Tool\Method\Check\php84()){$args[$nameHRH]=\http_get_last_response_headers();}elseif(isset(${$nameHRH})){$args[$nameHRH]=${$nameHRH};}},static function($type,$message,$file,$line)use(&$args){$args['errors']??=[];$args['errors'][]=[$message,$type,$file,$line];});if($args['errors']){$args['exception']=\Inilim\Tool\Method\Obj\getCollectionThrowable('File::get(...)');foreach($args['errors']as $err){[$message,$type,$file,$line]=$err;$args['exception'][]=new \ErrorException($message,$type,$type,$file,$line);}unset($args['errors']);}if($args['result']===false){if($throw&&$args['exception']){throw $args['exception'];}return['result'=>null,'exception'=>$args['exception'],'http_response_header'=>$args['http_response_header']];}return['result'=>$args['result'],'exception'=>$args['exception'],'http_response_header'=>$args['http_response_header']];}
    }if(!\Inilim\Tool\File::__definedIfNot('json')){
    function json(string $pathToFile,int $flags=0,bool $lock=false,bool $throw=false,$default=null){if($lock){$result=\Inilim\Tool\Method\File\sharedGet($pathToFile);}else{$result=\Inilim\Tool\Method\File\get($pathToFile);}if($result['exception']){if($throw){throw $result['exception'];}\Inilim\Tool\Method\Other\__setErrorLast(-1,\sprintf('Read file "%s" failed',$pathToFile),'',-1);return $default;}if(!\Inilim\Tool\Method\Check\isJson($result['result'])){$m=\sprintf('Content from file "%s" not json',$pathToFile);if($throw){throw new \JsonException($m);}\Inilim\Tool\Method\Other\__setErrorLast(-1,$m,'',-1);return $default;}return \json_decode($result['result'],true,512,$flags);}
    }if(!\Inilim\Tool\File::__definedIfNot('sharedGet')){
    function sharedGet(string $pathToFile,bool $throw=false):array{$args=['pathToFile'=>$pathToFile,'result'=>null,'e'=>null,'errors'=>null];\Inilim\Tool\Method\Other\tryCallWithErrHandler(static function()use(&$args){$handle=\fopen($args['pathToFile'],'rb');if($handle){try{if(\flock($handle,\LOCK_SH)){\clearstatcache(true,$args['pathToFile']);$args['result']=\fread($handle,\filesize($args['pathToFile'])?:1);\flock($handle,\LOCK_UN);}}finally{\fclose($handle);}}},static function($type,$message,$file,$line)use(&$args){$args['errors']??=[];$args['errors'][]=[$message,$type,$file,$line];});if($args['errors']){$args['e']=\Inilim\Tool\Method\Obj\getCollectionThrowable();foreach($args['errors']as $err){$args['e'][]=new \ErrorException($err[0],$err[1],$err[1],$err[2],$err[3]);}unset($args['errors']);}if($args['result']===false||$args['result']===null){if($throw&&$args['e']){throw $args['e'];}return['result'=>null,'exception'=>$args['e']];}return['result'=>$args['result'],'exception'=>$args['e']];}
    }}namespace Inilim\Tool\Method\Path{if(!\Inilim\Tool\Path::__definedIfNot('normalize')){
    function normalize(string $path):string{$path=\strtr($path,'\\','/');$path=\Inilim\Tool\Method\Str\deduplicate($path,'/');if(':'===\Inilim\Tool\Method\LarStr\substr($path,1,1)){$path=\Inilim\Tool\Method\LarStr\ucfirst($path);}return $path;}
    }if(!\Inilim\Tool\Path::__definedIfNot('realPath')){
    function realPath(string $path):?string{$value=\Inilim\Tool\Method\Other\tryCallWithErrHandler(static fn()=>\realpath($path),null);return \is_string($value)?$value:null;}
    }}namespace Inilim\Tool\Method\Str{if(!\Inilim\Tool\Str::__definedIfNot('deduplicate')){
    function deduplicate(string $string,string $character=' '){return \preg_replace('/'.\preg_quote($character,'/').'+/u',$character,$string);}
    }}namespace Inilim\Tool\Method\Other{if(!\Inilim\Tool\Other::__definedIfNot('extPhp')){
    function extPhp(string $ext,bool $rechecking=false):bool{static $o=null;$o ??=[];if(isset($o[$ext])&&false===$rechecking){return $o[$ext];}return $o[$ext]=\extension_loaded($ext);}
    }if(!\Inilim\Tool\Other::__definedIfNot('getType')){
    function getType($v,bool $trueFalseAsSeparateType=false):string{$r=\gettype($v);switch($r){case 'NULL':return 'null';case 'double':return 'float';case 'object':if(\PHP_VERSION_ID>=80100&&$v instanceof \UnitEnum){return 'enum';}if($v instanceof \Throwable){return 'exception';}return 'object';case 'boolean':if($trueFalseAsSeparateType){return $v===true?'true':'false';}return 'bool';case 'integer':return 'int';case 'resource (closed)':return 'resource_closed';case 'unknown type':return 'unknown_type';default:return $r;}}
    }if(!\Inilim\Tool\Other::__definedIfNot('tryCallWithErrHandler')){
    function tryCallWithErrHandler(callable $callable,?callable $handler,int $errorLevels=\E_ALL){$use=['handler'=>$handler,'exception'=>null,'result'=>null,'obj'=>new \stdClass()];$wrapHandler=static function($levelOrCode,$message,$file,$line,$context=[])use(&$use){if(null===$use['handler']){return true;}$context['isException']=isset($context['exception']);$context['isSuppress']=$context['isException']?false:!(\error_reporting()&$levelOrCode);$context['obj']=$use['obj'];try{$handlerResult=$use['handler']($levelOrCode,$message,$file,$line,$context);}catch(\Throwable $e){$use['exception']=$e;throw $e;}return $handlerResult!==false?true:false;};\set_error_handler($wrapHandler,$errorLevels);try{$use['result']=$callable($use['obj']);}catch(\Throwable $e){\restore_error_handler();if($use['exception']){throw $use['exception'];}$wrapHandler -> __invoke($e -> getCode(),$e -> getMessage(),$e -> getFile(),$e -> getLine(),['exception'=>$e]);return $use['result'];}\restore_error_handler();return $use['result'];}
    }if(!\Inilim\Tool\Other::__definedIfNot('tryCallWithErrHandler_m2')){
    function tryCallWithErrHandler_m2(callable $callable,?callable $handler=null,int $errorLevels=\E_ALL){if(null===$handler){$handler=static function($levelOrCode,string $message,string $file,int $line){\Inilim\Tool\Method\Other\__setErrorLast((int) $levelOrCode,$message,$file,$line);};}return \Inilim\Tool\Method\Other\tryCallWithErrHandler($callable,$handler,$errorLevels);}
    }if(!\Inilim\Tool\Other::__definedIfNot('__setErrorLast')){
    function __setErrorLast(int $type,string $message,string $file,int $line):void{\Inilim\Tool\Method\Other\__state()-> error=['type'=>$type,'message'=>$message,'file'=>$file,'line'=>$line];}
    }if(!\Inilim\Tool\Other::__definedIfNot('__state')){
    function __state():object{static $o=null;return $o ??= new class{var?array $error=null;};}
    }}namespace Inilim\Tool\Method\FS{if(!\Inilim\Tool\FS::__definedIfNot('isFile')){
    function isFile(string $filename):bool{$value=\Inilim\Tool\Method\FS\isFile_m2([$filename]);return \Inilim\Tool\Method\PF\array_first($value);}
    }if(!\Inilim\Tool\FS::__definedIfNot('isFile_m2')){
    function isFile_m2($filenames):array{\is_string($filenames)&&$filenames=[$filenames];$value=\Inilim\Tool\Method\Other\tryCallWithErrHandler_m2(static function()use(&$filenames){$results=[];foreach($filenames as $filename){\clearstatcache(false,$filename);$t=\is_file($filename);$results[$filename]=null===$t?false:$t;}return $results;});return \is_array($value)?$value:[];}
    }}namespace Inilim\Tool\Method\Zip{if(!\Inilim\Tool\Zip::__definedIfNot('getObjFrom')){
    function getObjFrom($source):?object{\Inilim\Tool\Method\Assert\extPhp('zip');$type=\Inilim\Tool\Method\Other\getType($source);if($type==='string'){if(!\Inilim\Tool\Method\FS\isFile($source)){\Inilim\Tool\Method\Other\__setErrorLast(-1,\sprintf('File "%s", not exist',$source),'',-1);return null;}$zip=\Inilim\Tool\Method\Zip\open($source);if(null===$zip){\Inilim\Tool\Method\Other\__setErrorLast(-1,\sprintf('File "%s", open failed',$source),'',-1);return null;}}elseif($type==='object'){if(!$source instanceof \ZipArchive){\Inilim\Tool\Method\Other\__setErrorLast(-1,\sprintf('Expected (arg #0) a string or \ZipArchive. Got: %s',\get_class($source)),'',-1);return null;}$zip=$source;if($zip -> filename===''){\Inilim\Tool\Method\Other\__setErrorLast(-1,'Uninitialized zip','',-1);return null;}}else{\Inilim\Tool\Method\Other\__setErrorLast(-1,\sprintf('Expected (arg #0) a string or \ZipArchive. Got: %s',$type),'',-1);return null;}return $zip;}
    }if(!\Inilim\Tool\Zip::__definedIfNot('open')){
    function open(string $filename,int $flags=0):?\ZipArchive{\Inilim\Tool\Method\Assert\extPhp('zip');$_filename=\Inilim\Tool\Method\Path\realPath($filename);if(!$_filename){\Inilim\Tool\Method\Other\__setErrorLast(-1,'File not found',$filename,-1);return null;}$_filename=\Inilim\Tool\Method\Path\normalize($_filename);$zip=new \ZipArchive();$status=\Inilim\Tool\Method\Other\tryCallWithErrHandler(static fn()=>$zip -> open($_filename,$flags),null);if($status!==true){if(\is_int($status)){$errors=[\ZipArchive :: ER_EXISTS=>'File already exists',\ZipArchive :: ER_INCONS=>'Zip archive inconsistent',\ZipArchive :: ER_INVAL=>'Invalid argument',\ZipArchive :: ER_MEMORY=>'Memory allocation failure',\ZipArchive :: ER_NOENT=>'No such file',\ZipArchive :: ER_NOZIP=>'Not a zip archive',\ZipArchive :: ER_OPEN=>'Can\'t open file',\ZipArchive :: ER_READ=>'Read error',\ZipArchive :: ER_SEEK=>'Seek error'];\Inilim\Tool\Method\Other\__setErrorLast(-1,$errors[$status]?? 'Zip open failed',$filename,-1);}else{\Inilim\Tool\Method\Other\__setErrorLast(-1,'Zip open failed',$filename,-1);}return null;}return $zip;}
    }}namespace Inilim\Tool\Method\Obj{if(!\Inilim\Tool\Obj::__definedIfNot('getCollectionThrowable')){
    function getCollectionThrowable(string $message = '', int $code = 0, ?int $line = null, ?string $file = null, ?\Throwable $previous = null): object
{
    return new class($message, $code, $line, $file, $previous) extends \Exception implements \ArrayAccess, \IteratorAggregate, \Countable
    {
        protected array $a = [];
        function __construct(string $message, int $code, ?int $line, ?string $file, ?\Throwable $previous)
        {
            parent::__construct($message, $code, $previous);
            $this->line = $line ?? -1;
            $this->file = $file ?? '';
        }
        function getIterator(): \Generator
        {
            foreach ($this->a as $k => $e) {
                yield $k => $e;
            }
        }
        #[\ReturnTypeWillChange]
        function offsetExists($offset): bool
        {
            return isset($this->a[$offset]);
        }
        #[\ReturnTypeWillChange]
        function offsetGet($offset): ?\Throwable
        {
            return $this->a[$offset] ?? null;
        }
        #[\ReturnTypeWillChange]
        function offsetSet($offset, $e): void
        {
            if (!$e instanceof \Throwable) {
                throw new \InvalidArgumentException('Value must be of type \Throwable');
            }
            if ($offset === null) {
                $this->a[] = $e;
            } else {
                $this->a[$offset] = $e;
            }
        }
        #[\ReturnTypeWillChange]
        function offsetUnset($offset): void
        {
            unset($this->a[$offset]);
        }
        function count(): int
        {
            return \count($this->a);
        }
    };
}
    }}namespace Inilim\Tool\Method\Assert{if(!\Inilim\Tool\Assert::__definedIfNot('extPhp')){
    function extPhp(string $nameExt,string $message=''){if(false===\Inilim\Tool\Method\Other\extPhp($nameExt)){throw new \InvalidArgumentException(\sprintf($message?:'PHP Extension "%s" not found',$nameExt));}}
    }}namespace Inilim\Tool\Method\Check{if(!\Inilim\Tool\Check::__definedIfNot('isJson')){
    function isJson($value):bool{if(!\is_string($value)){return false;}return \Inilim\Tool\Method\PF\json_validate($value);}
    }if(!\Inilim\Tool\Check::__definedIfNot('php83')){
    function php83():bool{return \PHP_VERSION_ID>=80300?true:false;}
    }if(!\Inilim\Tool\Check::__definedIfNot('php84')){
    function php84():bool{return \PHP_VERSION_ID>=80400?true:false;}
    }if(!\Inilim\Tool\Check::__definedIfNot('php85')){
    function php85():bool{return \PHP_VERSION_ID>=80500?true:false;}
    }}namespace Inilim\Tool\Method\PF{if(!\Inilim\Tool\PF::__definedIfNot('array_first')){
    function array_first(array $array){if(\Inilim\Tool\Method\Check\php85()){return \array_first($array);}foreach($array as $value){return $value;}return null;}
    }if(!\Inilim\Tool\PF::__definedIfNot('json_validate')){
    function json_validate(string $json,int $depth=512,int $flags=0):bool{if(\Inilim\Tool\Method\Check\php83()){return \json_validate($json,$depth,$flags);}if(0!==$flags&&\defined('JSON_INVALID_UTF8_IGNORE')&&\JSON_INVALID_UTF8_IGNORE!==$flags){throw new \Error('PF::json_validate(): Argument #3 ($flags) must be a valid flag (allowed flags: JSON_INVALID_UTF8_IGNORE)');}if($depth<=0){throw new \Error('PF::json_validate(): Argument #2 ($depth) must be greater than 0');}$json_max_depth=0x7fffffff;if($depth>$json_max_depth){throw new \Error(\sprintf('PF::json_validate(): Argument #2 ($depth) must be less than %d',$json_max_depth));}\json_decode($json,true,$depth,$flags);return \JSON_ERROR_NONE===\json_last_error();}
    }}namespace Inilim\Tool\Method\LarStr{if(!\Inilim\Tool\LarStr::__definedIfNot('substr')){
    function substr($string,$start,$length=null,$encoding='UTF-8'){return \mb_substr($string,$start,$length,$encoding);}
    }if(!\Inilim\Tool\LarStr::__definedIfNot('ucfirst')){
    function ucfirst($string){$first=\mb_substr($string,0,1,'UTF-8');return \mb_strtoupper($first,'UTF-8').\mb_substr($string,1,null,'UTF-8');}
    }}