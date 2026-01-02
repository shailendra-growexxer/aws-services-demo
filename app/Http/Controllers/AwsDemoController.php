<?php

namespace App\Http\Controllers;

use App\Services\AwsDemoService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AwsDemoController extends Controller
{
    protected AwsDemoService $awsService;

    public function __construct(AwsDemoService $awsService)
    {
        $this->awsService = $awsService;
    }

    // S3 Methods
    public function listS3Objects(Request $request): JsonResponse
    {
        $bucket = $request->input('bucket');
        return response()->json($this->awsService->listS3Objects($bucket));
    }

    public function putS3Object(Request $request): JsonResponse
    {
        $this->awsService->putS3Object(
            $request->input('bucket'),
            $request->input('key'),
            $request->input('body')
        );
        return response()->json(['message' => 'Object uploaded successfully']);
    }

    public function getS3Object(Request $request): JsonResponse
    {
        $content = $this->awsService->getS3Object(
            $request->input('bucket'),
            $request->input('key')
        );
        return response()->json(['content' => $content]);
    }

    public function deleteS3Object(Request $request): JsonResponse
    {
        $this->awsService->deleteS3Object(
            $request->input('bucket'),
            $request->input('key')
        );
        return response()->json(['message' => 'Object deleted successfully']);
    }

    // SNS Methods
    public function publishSnsMessage(Request $request): JsonResponse
    {
        $messageId = $this->awsService->publishSnsMessage(
            $request->input('topicArn'),
            $request->input('message')
        );
        return response()->json(['messageId' => $messageId]);
    }

    // SQS Methods
    public function sendSqsMessage(Request $request): JsonResponse
    {
        $messageId = $this->awsService->sendSqsMessage(
            $request->input('queueUrl'),
            $request->input('messageBody')
        );
        return response()->json(['messageId' => $messageId]);
    }

    public function receiveSqsMessages(Request $request): JsonResponse
    {
        $messages = $this->awsService->receiveSqsMessages(
            $request->input('queueUrl'),
            $request->input('maxMessages', 1)
        );
        return response()->json($messages);
    }

    // SSM Methods
    public function getSsmParameter(Request $request): JsonResponse
    {
        $value = $this->awsService->getSsmParameter($request->input('name'));
        return response()->json(['value' => $value]);
    }

    // Step Functions Methods
    public function startStateMachine(Request $request): JsonResponse
    {
        $executionArn = $this->awsService->startStateMachine(
            $request->input('stateMachineArn'),
            $request->input('input', [])
        );
        return response()->json(['executionArn' => $executionArn]);
    }

    // EC2 Methods
    public function listEc2Instances(): JsonResponse
    {
        return response()->json($this->awsService->listEc2Instances());
    }

    public function listVpcs(): JsonResponse
    {
        return response()->json($this->awsService->listVpcs());
    }

    public function listSecurityGroups(): JsonResponse
    {
        return response()->json($this->awsService->listSecurityGroups());
    }

    // Lambda Methods
    public function listLambdaFunctions(): JsonResponse
    {
        return response()->json($this->awsService->listLambdaFunctions());
    }

    public function invokeLambda(Request $request): JsonResponse
    {
        $result = $this->awsService->invokeLambda(
            $request->input('functionName'),
            $request->input('payload', [])
        );
        return response()->json($result);
    }

    // DynamoDB Methods
    public function listDynamoDbTables(): JsonResponse
    {
        return response()->json($this->awsService->listDynamoDbTables());
    }

    public function getDynamoDbItem(Request $request): JsonResponse
    {
        $item = $this->awsService->getDynamoDbItem(
            $request->input('tableName'),
            $request->input('key', [])
        );
        return response()->json($item);
    }

    public function putDynamoDbItem(Request $request): JsonResponse
    {
        $this->awsService->putDynamoDbItem(
            $request->input('tableName'),
            $request->input('item', [])
        );
        return response()->json(['message' => 'Item saved successfully']);
    }

    // RDS Methods
    public function listRdsInstances(): JsonResponse
    {
        return response()->json($this->awsService->listRdsInstances());
    }

    // CloudWatch Methods
    public function getCloudWatchMetrics(Request $request): JsonResponse
    {
        $metrics = $this->awsService->getCloudWatchMetrics(
            $request->input('namespace'),
            $request->input('metricName'),
            $request->input('period', 3600)
        );
        return response()->json($metrics);
    }

    public function putCloudWatchMetric(Request $request): JsonResponse
    {
        $this->awsService->putCloudWatchMetric(
            $request->input('namespace'),
            $request->input('metricName'),
            $request->input('value'),
            $request->input('dimensions', [])
        );
        return response()->json(['message' => 'Metric published successfully']);
    }

    // IAM Methods
    public function listIamUsers(): JsonResponse
    {
        return response()->json($this->awsService->listIamUsers());
    }

    public function listIamRoles(): JsonResponse
    {
        return response()->json($this->awsService->listIamRoles());
    }

    // SES Methods
    public function sendEmail(Request $request): JsonResponse
    {
        $messageId = $this->awsService->sendEmail(
            $request->input('to'),
            $request->input('subject'),
            $request->input('body'),
            $request->input('from')
        );
        return response()->json(['messageId' => $messageId]);
    }

    public function listSesIdentities(): JsonResponse
    {
        return response()->json($this->awsService->listSesIdentities());
    }

    // CloudFormation Methods
    public function listCloudFormationStacks(): JsonResponse
    {
        return response()->json($this->awsService->listCloudFormationStacks());
    }

    // API Gateway Methods
    public function listApiGateways(): JsonResponse
    {
        return response()->json($this->awsService->listApiGateways());
    }

    // CloudFront Methods
    public function listCloudFrontDistributions(): JsonResponse
    {
        return response()->json($this->awsService->listCloudFrontDistributions());
    }

    // Route53 Methods
    public function listRoute53HostedZones(): JsonResponse
    {
        return response()->json($this->awsService->listRoute53HostedZones());
    }

    // ECS Methods
    public function listEcsClusters(): JsonResponse
    {
        return response()->json($this->awsService->listEcsClusters());
    }

    // Secrets Manager Methods
    public function listSecrets(): JsonResponse
    {
        return response()->json($this->awsService->listSecrets());
    }

    public function getSecret(Request $request): JsonResponse
    {
        $secret = $this->awsService->getSecret($request->input('secretId'));
        return response()->json(['secret' => $secret]);
    }

    // KMS Methods
    public function listKmsKeys(): JsonResponse
    {
        return response()->json($this->awsService->listKmsKeys());
    }

    // Cognito Methods
    public function listCognitoUserPools(): JsonResponse
    {
        return response()->json($this->awsService->listCognitoUserPools());
    }

    // Rekognition Methods
    public function detectLabels(Request $request): JsonResponse
    {
        $labels = $this->awsService->detectLabels($request->input('imagePath'));
        return response()->json($labels);
    }

    public function detectFaces(Request $request): JsonResponse
    {
        $faces = $this->awsService->detectFaces($request->input('imagePath'));
        return response()->json($faces);
    }

    // Translate Methods
    public function translateText(Request $request): JsonResponse
    {
        $translated = $this->awsService->translateText(
            $request->input('text'),
            $request->input('sourceLanguage'),
            $request->input('targetLanguage')
        );
        return response()->json(['translatedText' => $translated]);
    }

    // Polly Methods
    public function synthesizeSpeech(Request $request): JsonResponse
    {
        $audio = $this->awsService->synthesizeSpeech(
            $request->input('text'),
            $request->input('voiceId', 'Joanna'),
            $request->input('outputFormat', 'mp3')
        );
        return response()->json(['audio' => $audio]);
    }

    // Comprehend Methods
    public function detectSentiment(Request $request): JsonResponse
    {
        $result = $this->awsService->detectSentiment(
            $request->input('text'),
            $request->input('languageCode', 'en')
        );
        return response()->json($result);
    }

    public function detectEntities(Request $request): JsonResponse
    {
        $entities = $this->awsService->detectEntities(
            $request->input('text'),
            $request->input('languageCode', 'en')
        );
        return response()->json($entities);
    }

    // Textract Methods
    public function detectDocumentText(Request $request): JsonResponse
    {
        $result = $this->awsService->detectDocumentText($request->input('documentPath'));
        return response()->json($result);
    }

    // Transcribe Methods
    public function startTranscriptionJob(Request $request): JsonResponse
    {
        $jobName = $this->awsService->startTranscriptionJob(
            $request->input('jobName'),
            $request->input('mediaFileUri'),
            $request->input('languageCode', 'en-US')
        );
        return response()->json(['jobName' => $jobName]);
    }

    // CloudTrail Methods
    public function listCloudTrailTrails(): JsonResponse
    {
        return response()->json($this->awsService->listCloudTrailTrails());
    }

    // ELB Methods
    public function listLoadBalancers(): JsonResponse
    {
        return response()->json($this->awsService->listLoadBalancers());
    }

    // Auto Scaling Methods
    public function listAutoScalingGroups(): JsonResponse
    {
        return response()->json($this->awsService->listAutoScalingGroups());
    }

    // Glacier Methods
    public function listGlacierVaults(): JsonResponse
    {
        return response()->json($this->awsService->listGlacierVaults());
    }

    // Redshift Methods
    public function listRedshiftClusters(): JsonResponse
    {
        return response()->json($this->awsService->listRedshiftClusters());
    }

    // ElastiCache Methods
    public function listElastiCacheClusters(): JsonResponse
    {
        return response()->json($this->awsService->listElastiCacheClusters());
    }

    // Kinesis Methods
    public function listKinesisStreams(): JsonResponse
    {
        return response()->json($this->awsService->listKinesisStreams());
    }

    public function putKinesisRecord(Request $request): JsonResponse
    {
        $sequenceNumber = $this->awsService->putKinesisRecord(
            $request->input('streamName'),
            $request->input('data'),
            $request->input('partitionKey', 'default')
        );
        return response()->json(['sequenceNumber' => $sequenceNumber]);
    }

    // EventBridge Methods
    public function listEventBridgeRules(): JsonResponse
    {
        return response()->json($this->awsService->listEventBridgeRules());
    }

    public function putEventBridgeEvent(Request $request): JsonResponse
    {
        $eventId = $this->awsService->putEventBridgeEvent(
            $request->input('source'),
            $request->input('detailType'),
            $request->input('detail', [])
        );
        return response()->json(['eventId' => $eventId]);
    }

    // Batch Methods
    public function listBatchJobQueues(): JsonResponse
    {
        return response()->json($this->awsService->listBatchJobQueues());
    }

    // Lightsail Methods
    public function listLightsailInstances(): JsonResponse
    {
        return response()->json($this->awsService->listLightsailInstances());
    }

    // CodeDeploy Methods
    public function listCodeDeployApplications(): JsonResponse
    {
        return response()->json($this->awsService->listCodeDeployApplications());
    }

    // CodePipeline Methods
    public function listCodePipelines(): JsonResponse
    {
        return response()->json($this->awsService->listCodePipelines());
    }

    // Elasticsearch Methods
    public function listElasticsearchDomains(): JsonResponse
    {
        return response()->json($this->awsService->listElasticsearchDomains());
    }
}
