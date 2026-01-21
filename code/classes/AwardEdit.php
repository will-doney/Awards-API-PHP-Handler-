<?php
/** 
 * Endpoint class
 * 
 * This class allows for awards to be given and taken away from papers
 * 
 * @author Will Doney
 * 
 * @version Assesment 1
 */
class AwardEdit extends Endpoint
{
    //Assign or update an award to content
    protected function patch()
    {
        try {
            $db = new Database('db/chi2023.sqlite');


            $request_body = file_get_contents('php://input');
            $request_body = json_decode($request_body, true);

            if ($request_body === null || !array_key_exists('content_id', $request_body) || !array_key_exists('award_id', $request_body)) {
                throw new ClientError("Content ID and Award ID are required", 400);
            }

            $sql = 'SELECT COUNT(*) FROM content WHERE id = :content_id';
            $params = ['content_id' => $request_body['content_id']];
            $contentExists = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($contentExists == 0) {
                throw new ClientError("Content ID does not exist", 400);
            }

            $sql = 'SELECT COUNT(*) FROM award WHERE id = :award_id';
            $params = ['award_id' => $request_body['award_id']];
            $awardExists = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($awardExists == 0) {
                throw new ClientError("Award ID does not exist", 400);
            }

            $sql = 'SELECT COUNT(*) FROM content_has_award WHERE content = :content_id';
            $params = ['content_id' => $request_body['content_id']];
            $awardAssigned = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($awardAssigned > 0) {
                $sql = 'UPDATE content_has_award SET award = :award_id WHERE content = :content_id';
                $params['award_id'] = $request_body['award_id'];
                $db->executeSQL($sql, $params);
                $this->setData("Award updated successfully for content");

            } else {
                $sql = 'INSERT INTO content_has_award (content, award) VALUES (:content_id, :award_id)';
                $db->executeSQL($sql, $params);
                $this->setData("Award assigned successfully to content");
            }
        } catch (Exception $e) {
            $this->setData("Error: " . $e->getMessage());
        }
    }

    //Remove an award from content
    protected function delete()
    {
        try {
            $db = new Database('db/chi2023.sqlite');

            $request_body = file_get_contents('php://input');
            $request_body = json_decode($request_body, true);

            if ($request_body === null || !array_key_exists('content_id', $request_body)) {
                throw new ClientError("Content ID is required", 400);
            }

            $sql = 'SELECT COUNT(*) FROM content WHERE id = :content_id';
            $params = ['content_id' => $request_body['content_id']];
            $contentExists = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($contentExists == 0) {
                throw new ClientError("Content ID does not exist", 400);
            }

            $sql = 'SELECT COUNT(*) FROM content_has_award WHERE content = :content_id';
            $params = ['content_id' => $request_body['content_id']];
            $awardAssigned = $db->executeSQL($sql, $params)[0]['COUNT(*)'];

            if ($awardAssigned == 0) {
                throw new ClientError("Content does not have an award", 400);
            }

            $sql = 'DELETE FROM content_has_award WHERE content = :content_id';
            $db->executeSQL($sql, $params);

            $this->setData("Award removed successfully from content");
        } catch (Exception $e) {
            $this->setData("Error: " . $e->getMessage());
        }
    }
}