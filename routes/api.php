<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AwsDemoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// AWS Services Demo Routes
Route::prefix('aws')->group(function () {
    // S3 Routes
    Route::get('/s3/objects', [AwsDemoController::class, 'listS3Objects']);
    Route::post('/s3/objects', [AwsDemoController::class, 'putS3Object']);
    Route::get('/s3/objects/get', [AwsDemoController::class, 'getS3Object']);
    Route::delete('/s3/objects', [AwsDemoController::class, 'deleteS3Object']);

    // SNS Routes
    Route::post('/sns/publish', [AwsDemoController::class, 'publishSnsMessage']);

    // SQS Routes
    Route::post('/sqs/send', [AwsDemoController::class, 'sendSqsMessage']);
    Route::post('/sqs/receive', [AwsDemoController::class, 'receiveSqsMessages']);

    // SSM Routes
    Route::get('/ssm/parameter', [AwsDemoController::class, 'getSsmParameter']);

    // Step Functions Routes
    Route::post('/step-functions/start', [AwsDemoController::class, 'startStateMachine']);

    // EC2 Routes
    Route::get('/ec2/instances', [AwsDemoController::class, 'listEc2Instances']);
    Route::get('/ec2/vpcs', [AwsDemoController::class, 'listVpcs']);
    Route::get('/ec2/security-groups', [AwsDemoController::class, 'listSecurityGroups']);

    // Lambda Routes
    Route::get('/lambda/functions', [AwsDemoController::class, 'listLambdaFunctions']);
    Route::post('/lambda/invoke', [AwsDemoController::class, 'invokeLambda']);

    // DynamoDB Routes
    Route::get('/dynamodb/tables', [AwsDemoController::class, 'listDynamoDbTables']);
    Route::get('/dynamodb/item', [AwsDemoController::class, 'getDynamoDbItem']);
    Route::post('/dynamodb/item', [AwsDemoController::class, 'putDynamoDbItem']);

    // RDS Routes
    Route::get('/rds/instances', [AwsDemoController::class, 'listRdsInstances']);

    // CloudWatch Routes
    Route::get('/cloudwatch/metrics', [AwsDemoController::class, 'getCloudWatchMetrics']);
    Route::post('/cloudwatch/metric', [AwsDemoController::class, 'putCloudWatchMetric']);

    // IAM Routes
    Route::get('/iam/users', [AwsDemoController::class, 'listIamUsers']);
    Route::get('/iam/roles', [AwsDemoController::class, 'listIamRoles']);

    // SES Routes
    Route::post('/ses/send-email', [AwsDemoController::class, 'sendEmail']);
    Route::get('/ses/identities', [AwsDemoController::class, 'listSesIdentities']);

    // CloudFormation Routes
    Route::get('/cloudformation/stacks', [AwsDemoController::class, 'listCloudFormationStacks']);

    // API Gateway Routes
    Route::get('/apigateway/apis', [AwsDemoController::class, 'listApiGateways']);

    // CloudFront Routes
    Route::get('/cloudfront/distributions', [AwsDemoController::class, 'listCloudFrontDistributions']);

    // Route53 Routes
    Route::get('/route53/hosted-zones', [AwsDemoController::class, 'listRoute53HostedZones']);

    // ECS Routes
    Route::get('/ecs/clusters', [AwsDemoController::class, 'listEcsClusters']);

    // Secrets Manager Routes
    Route::get('/secrets-manager/secrets', [AwsDemoController::class, 'listSecrets']);
    Route::get('/secrets-manager/secret', [AwsDemoController::class, 'getSecret']);

    // KMS Routes
    Route::get('/kms/keys', [AwsDemoController::class, 'listKmsKeys']);

    // Cognito Routes
    Route::get('/cognito/user-pools', [AwsDemoController::class, 'listCognitoUserPools']);

    // Rekognition Routes
    Route::post('/rekognition/detect-labels', [AwsDemoController::class, 'detectLabels']);
    Route::post('/rekognition/detect-faces', [AwsDemoController::class, 'detectFaces']);

    // Translate Routes
    Route::post('/translate/text', [AwsDemoController::class, 'translateText']);

    // Polly Routes
    Route::post('/polly/synthesize', [AwsDemoController::class, 'synthesizeSpeech']);

    // Comprehend Routes
    Route::post('/comprehend/sentiment', [AwsDemoController::class, 'detectSentiment']);
    Route::post('/comprehend/entities', [AwsDemoController::class, 'detectEntities']);

    // Textract Routes
    Route::post('/textract/detect-text', [AwsDemoController::class, 'detectDocumentText']);

    // Transcribe Routes
    Route::post('/transcribe/start-job', [AwsDemoController::class, 'startTranscriptionJob']);

    // CloudTrail Routes
    Route::get('/cloudtrail/trails', [AwsDemoController::class, 'listCloudTrailTrails']);

    // ELB Routes
    Route::get('/elb/load-balancers', [AwsDemoController::class, 'listLoadBalancers']);

    // Auto Scaling Routes
    Route::get('/autoscaling/groups', [AwsDemoController::class, 'listAutoScalingGroups']);

    // Glacier Routes
    Route::get('/glacier/vaults', [AwsDemoController::class, 'listGlacierVaults']);

    // Redshift Routes
    Route::get('/redshift/clusters', [AwsDemoController::class, 'listRedshiftClusters']);

    // ElastiCache Routes
    Route::get('/elasticache/clusters', [AwsDemoController::class, 'listElastiCacheClusters']);

    // Kinesis Routes
    Route::get('/kinesis/streams', [AwsDemoController::class, 'listKinesisStreams']);
    Route::post('/kinesis/put-record', [AwsDemoController::class, 'putKinesisRecord']);

    // EventBridge Routes
    Route::get('/eventbridge/rules', [AwsDemoController::class, 'listEventBridgeRules']);
    Route::post('/eventbridge/put-event', [AwsDemoController::class, 'putEventBridgeEvent']);

    // Batch Routes
    Route::get('/batch/job-queues', [AwsDemoController::class, 'listBatchJobQueues']);

    // Lightsail Routes
    Route::get('/lightsail/instances', [AwsDemoController::class, 'listLightsailInstances']);

    // CodeDeploy Routes
    Route::get('/codedeploy/applications', [AwsDemoController::class, 'listCodeDeployApplications']);

    // CodePipeline Routes
    Route::get('/codepipeline/pipelines', [AwsDemoController::class, 'listCodePipelines']);

    // Elasticsearch Routes
    Route::get('/elasticsearch/domains', [AwsDemoController::class, 'listElasticsearchDomains']);
});
