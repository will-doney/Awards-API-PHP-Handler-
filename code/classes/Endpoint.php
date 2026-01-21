<?php
/** 
 * Endpoint class
 * 
 * This is the base class for all endpoints. It contains basic functionality
 * for handling requests. It will return a 405 error for any method that is
 * not implemented.
 * 
 * @author Will Doney
 * 
 * @version Assesment 1
 */
class Endpoint
{
    private $data;
 
    public function __construct()
    {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $this->get();
                break;
            case 'POST':
                $this->post();
                break;
            case 'PATCH':
                $this->patch();
                break;
            case 'PUT':
                $this->put();
                break;
            case 'DELETE':
                $this->delete();
                break;
            default:
                throw new ClientError("Method not allowed", 405);
                break;
        }
    }
 
    /** Setter method */
    protected function setData($data)
    {
        $this->data = $data;
    }
 
    /** Getter method */
    public function getData()
    {
        return $this->data;
    }
    
    /** Default method for GET requests */
    protected function get()
    {
        throw new ClientError("GET method not allowed", 405);
    }
 
    /** Default method for POST requests */
    protected function post()
    {
        throw new ClientError("POST method not allowed", 405);
    }
 
    /** Default method for PATCH requests */
    protected function patch()
    {
        throw new ClientError("PATCH method not allowed", 405);
    }
 
    /** Default method for PUT requests */
    protected function put()
    {
        throw new ClientError("PUT method not allowed", 405);
    }
 
    /** Default method for DELETE requests */
    protected function delete()
    {
        throw new ClientError("DELETE method not allowed", 405);
    }
 
}