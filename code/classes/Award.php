<?php
/** 
 * Endpoint class
 * 
 * This class handles the award information with functions 
 * for getting all the award names and ids with a post function 
 * for making new awards, a patch function for changing awards 
 * and a delete function for deleting awards
 * 
 * @author Will Doney
 * 
 * @version Assesment 1
 */
class Award extends Endpoint
{
    // returns award data 
    protected function get()
    {
        $db = new Database('db/chi2023.sqlite');
        $sql = 'SELECT DISTINCT award.id AS award_id,
                    award.name
                FROM award';
        $params = [];

        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }
    // allows for a new award to be made without having to assign an id
    protected function post() 
    {
        try {
            $db = new Database('db/chi2023.sqlite');

            $sql = 'SELECT COUNT(*) FROM award WHERE name = :name';
            $request_body = file_get_contents('php://input');
            $request_body = json_decode($request_body, true);

            if ($request_body === null) {
                throw new ClientError("No data provided", 400);
            }
            
            if (array_key_exists('name', $request_body)) {
                $params['name'] = $request_body['name'];
            } else {
                throw new ClientError("Name is required", 400);
            }

            $existingAward = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($existingAward > 0) {
                throw new ClientError("Award name must be unique", 400);
            }

            $sql = 'INSERT INTO award (name) VALUES (:name)';
            $db->executeSQL($sql, $params);
            $this->setData("Award added successfully");
        } catch (Exception $e) {
            $this->setData("Error: " . $e->getMessage());
        }
    }
    // gives the option to either change an award id or name
    protected function patch() 
    {
        try {
            $db = new Database('db/chi2023.sqlite');

            $request_body = file_get_contents('php://input');
            $request_body = json_decode($request_body, true);

            if ($request_body === null || !array_key_exists('award_id', $request_body) || !array_key_exists('name', $request_body)) {
                throw new ClientError("Award ID and new name are required", 400);
            }

            $sql = 'SELECT COUNT(*) FROM award WHERE id = :award_id';
            $params = ['award_id' => $request_body['award_id']];
            $existingAward = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($existingAward == 0) {
                throw new ClientError("Award ID does not exist", 400);
            }

            $sql = 'SELECT COUNT(*) FROM award WHERE name = :name AND id != :award_id';
            $params['name'] = $request_body['name'];
            $existingName = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($existingName > 0) {
                throw new ClientError("Award name must be unique", 400);
            }

            $sql = 'UPDATE award SET name = :name WHERE id = :award_id';
            $db->executeSQL($sql, $params);

            $this->setData("Award updated successfully");
        } catch (Exception $e) {
            $this->setData("Error: " . $e->getMessage());
        }
    }
    // allows for an award to be deleted using its id
    protected function delete() 
    {
        try {
            $db = new Database('db/chi2023.sqlite');

            $request_body = file_get_contents('php://input');
            $request_body = json_decode($request_body, true);

            if ($request_body === null || !array_key_exists('award_id', $request_body)) {
                throw new ClientError("Award ID is required", 400);
            }

            $sql = 'SELECT COUNT(*) FROM award WHERE id = :award_id';
            $params = ['award_id' => $request_body['award_id']];
            $existingAward = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($existingAward == 0) {
                throw new ClientError("Award ID does not exist", 400);
            }

            $sql = 'DELETE FROM award WHERE id = :award_id';
            $db->executeSQL($sql, $params);

            $this->setData("Award deleted successfully");
        } catch (Exception $e) {
            $this->setData("Error: " . $e->getMessage());
        }
    }
}
